<?php

namespace BspEngine;

/**
 * Base class for a "page" — analogous to a BSP "Page with Flow Logic"
 * (a single .htm file combining ABAP event handlers + layout HTML).
 *
 * Lifecycle (mirrors BSP events), driven by Application::run():
 *
 *   1. onInitialization()   — always runs first (GET or POST)
 *   2. onInputProcessing()  — runs only when the request is a form submit (POST),
 *                              reads the OK-Code and form fields, may call navigate()
 *   3. onLayout()            — returns the variables for the page's content template
 *   4. template()            — path to the HTML fragment rendered with those variables
 */
abstract class BspPage
{
    protected Session $session;
    protected MessageManager $messages;

    /** @var array<string, mixed> merged $_GET + $_POST */
    protected array $request;

    protected string $method;
    protected ?string $redirectTo = null;

    public string $pageId;
    public string $title = '';

    public function __construct(
        Session $session,
        MessageManager $messages,
        array $request,
        string $method,
        string $pageId
    ) {
        $this->session  = $session;
        $this->messages = $messages;
        $this->request  = $request;
        $this->method   = $method;
        $this->pageId   = $pageId;
    }

    /** OnInitialization: prepare default data, runs on every request. */
    public function onInitialization(): void
    {
    }

    /** OnInputProcessing: handle form submit / OK-Code, runs only on POST. */
    public function onInputProcessing(): void
    {
    }

    /**
     * OnLayout: returns variables to be extracted into the content template.
     *
     * @return array<string, mixed>
     */
    abstract public function onLayout(): array;

    /** Absolute path to this page's content template (HTML fragment). */
    abstract public function template(): string;

    /**
     * Equivalent of `_m_navigation->next_page( '<page>.htm' )` — schedules a
     * redirect to another page once flow-logic processing is finished.
     */
    protected function navigate(string $pageId): void
    {
        $this->redirectTo = $pageId;
    }

    public function getRedirect(): ?string
    {
        return $this->redirectTo;
    }

    /**
     * Reads the SAP-style "OK-Code" / command field (lower-cased, trimmed).
     */
    protected function ok(): string
    {
        return strtolower(trim((string) ($this->request['okcode'] ?? '')));
    }

    /**
     * Reads a form field, with optional default — equivalent to
     * `request->get_form_field( '<key>' )`.
     */
    protected function input(string $key, $default = null)
    {
        return $this->request[$key] ?? $default;
    }

    /**
     * Runs the full BSP-like event flow and returns the rendered content
     * fragment, or null if a redirect was requested during processing.
     */
    public function process(): ?string
    {
        $this->onInitialization();

        if ($this->method === 'POST') {
            $this->onInputProcessing();
        }

        if ($this->redirectTo !== null) {
            return null;
        }

        $vars = $this->onLayout();

        return View::renderTemplate($this->template(), $vars);
    }
}
