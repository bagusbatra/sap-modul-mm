<?php

namespace BspEngine;

/**
 * Mimics ABAP's `MESSAGE ... TYPE 'S'/'E'/'W'/'I'` mechanism.
 *
 * Messages are stored as one-shot flash data in the session: pushed during
 * onInputProcessing(), then rendered once by the message_area component and
 * cleared — exactly how the SAP GUI message line behaves after navigation.
 */
class MessageManager
{
    public const TYPE_SUCCESS = 'S';
    public const TYPE_ERROR   = 'E';
    public const TYPE_WARNING = 'W';
    public const TYPE_INFO    = 'I';

    public function __construct()
    {
        if (!isset($_SESSION['sap_messages'])) {
            $_SESSION['sap_messages'] = [];
        }
    }

    private function add(string $type, string $text, ?string $id = null, ?string $number = null): void
    {
        $_SESSION['sap_messages'][] = [
            'type'   => $type,
            'text'   => $text,
            'id'     => $id,
            'number' => $number,
            'time'   => date('H:i:s'),
        ];
    }

    public function addSuccess(string $text, ?string $id = null, ?string $number = null): void
    {
        $this->add(self::TYPE_SUCCESS, $text, $id, $number);
    }

    public function addError(string $text, ?string $id = null, ?string $number = null): void
    {
        $this->add(self::TYPE_ERROR, $text, $id, $number);
    }

    public function addWarning(string $text, ?string $id = null, ?string $number = null): void
    {
        $this->add(self::TYPE_WARNING, $text, $id, $number);
    }

    public function addInfo(string $text, ?string $id = null, ?string $number = null): void
    {
        $this->add(self::TYPE_INFO, $text, $id, $number);
    }

    public function hasMessages(): bool
    {
        return !empty($_SESSION['sap_messages']);
    }

    public function hasError(): bool
    {
        foreach ($_SESSION['sap_messages'] ?? [] as $m) {
            if ($m['type'] === self::TYPE_ERROR) {
                return true;
            }
        }

        return false;
    }

    /**
     * Returns all queued messages and clears the queue (one-shot/flash).
     */
    public function pullAll(): array
    {
        $messages = $_SESSION['sap_messages'] ?? [];
        $_SESSION['sap_messages'] = [];

        return $messages;
    }
}
