<?php

namespace BspEngine;

/**
 * Front-controller orchestration — the BSP runtime equivalent.
 *
 * Responsibilities:
 *  - bootstraps Session / MessageManager / Navigation / Router
 *  - interprets the "OK-Code" command field, including `/n<page>` style
 *    direct-transaction navigation and `/nex` logoff
 *  - enforces a logon screen for pages that require authentication
 *  - dispatches to the resolved page class and runs its flow-logic events
 *  - renders the final HTML via the appropriate layout (login vs. main shell)
 */
class Application
{
    private Session $session;
    private MessageManager $messages;
    private Navigation $navigation;

    /** @var array<string, array{class: string, file: string, auth: bool}> */
    private array $pageRegistry;

    public function __construct()
    {
        $this->session      = new Session();
        $this->messages     = new MessageManager();
        $this->pageRegistry = require BSP_ROOT . '/config/pages.php';
        $this->navigation   = new Navigation(require BSP_ROOT . '/config/navigation.php');
    }

    public function run(): void
    {
        $method  = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $request = array_merge($_GET, $_POST);
        $okcode  = strtolower(trim((string) ($request['okcode'] ?? '')));

        // Global "command field" handling: `/n<page>` jumps directly to a
        // page (like SAP's `/n<tcode>`), `/nex` / `/nend` logs off.
        if (str_starts_with($okcode, '/n')) {
            $target = substr($okcode, 2);

            if ($target === '' || $target === 'home') {
                $this->redirect('home');
            }

            if ($target === 'ex' || $target === 'end') {
                $this->session->logout();
                $this->redirect('login');
            }

            $this->redirect($target);
        }

        $pageId = (string) ($request['page'] ?? 'home');
        [$pageId, $meta] = (new Router($this->pageRegistry))->resolve($pageId);

        // Auth guard — pages with auth=true require an active "logon".
        if (($meta['auth'] ?? true) && !$this->session->isLoggedIn() && $pageId !== 'login') {
            $this->redirect('login');
        }

        if ($pageId === 'login' && $this->session->isLoggedIn()) {
            $this->redirect('home');
        }

        require_once $meta['file'];

        /** @var class-string<BspPage> $class */
        $class = $meta['class'];

        /** @var BspPage $page */
        $page = new $class($this->session, $this->messages, $request, $method, $pageId);

        // Generic toolbar OK-Codes that apply regardless of the active page,
        // honoured only if the page itself didn't already redirect.
        $startTime = microtime(true);
        $content   = $page->process();

        if ($page->getRedirect() !== null) {
            $this->redirect($page->getRedirect());
        }

        if (($okcode === 'back' || $okcode === 'cancel') && $pageId !== 'home') {
            $this->redirect('home');
        }

        $responseTime = (int) round((microtime(true) - $startTime) * 1000);

        if ($pageId === 'login') {
            echo View::renderLayout('login', [
                'title'    => $page->title,
                'content'  => $content,
                'messages' => $this->messages->pullAll(),
                'session'  => $this->session,
            ]);

            return;
        }

        echo View::renderLayout('main', [
            'title'        => $page->title,
            'content'      => $content,
            'messages'     => $this->messages->pullAll(),
            'session'      => $this->session,
            'navigation'   => $this->navigation,
            'currentPage'  => $pageId,
            'responseTime' => $responseTime,
        ]);
    }

    private function redirect(string $pageId): void
    {
        $pageId = strtolower($pageId);
        header('Location: ?page=' . urlencode($pageId));
        exit;
    }
}
