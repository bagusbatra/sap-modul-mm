<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;
use BspEngine\EbanRepository;

/**
 * Release PR Simulator — Detail screen.
 *
 * Analogous to a BSP single-document display/processing page (e.g. ME54N
 * detail screen): shows one PR item and offers Approve / Reject actions
 * via OK-Code, each of which updates the release status and shows a
 * one-shot SAP message.
 */
class PrDetailPage extends BspPage
{
    public string $title = 'Release Purchase Requisition — Detail';

    private EbanRepository $repo;

    /** @var array<string, mixed>|null */
    private ?array $pr = null;

    private string $banfn = '';
    private string $bnfpo = '';

    /** OnInitialization: resolve banfn/bnfpo from the query string and load the PR item. */
    public function onInitialization(): void
    {
        $this->repo  = new EbanRepository();
        $this->banfn = trim((string) $this->input('banfn', ''));
        $this->bnfpo = trim((string) $this->input('bnfpo', ''));
        $this->pr    = $this->repo->find($this->banfn, $this->bnfpo);

        if ($this->pr === null) {
            $this->messages->addError(
                sprintf('Purchase Requisition %s/%s tidak ditemukan.', $this->banfn, $this->bnfpo),
                'ZBSP',
                '300'
            );
        }
    }

    /** OnInputProcessing: handle the Approve / Reject / Back OK-Codes. */
    public function onInputProcessing(): void
    {
        $ok = $this->ok();

        if ($ok === 'back' || $ok === 'cancel') {
            $this->navigate('pr-list');

            return;
        }

        if ($this->pr === null) {
            return;
        }

        switch ($ok) {
            case 'approve':
                if ($this->pr['zzrelstatus'] === EbanRepository::STATUS_APPROVED) {
                    $this->messages->addInfo('Purchase Requisition ini sudah berstatus Approved.', 'ZBSP', '301');

                    return;
                }

                $this->repo->updateReleaseStatus(
                    $this->banfn,
                    $this->bnfpo,
                    EbanRepository::STATUS_APPROVED,
                    $this->session->uname(),
                    'Disetujui melalui BSP Release PR Simulator'
                );

                $this->messages->addSuccess(
                    sprintf('Purchase Requisition %s/%s telah di-Approve.', $this->banfn, $this->bnfpo),
                    'ZBSP',
                    '302'
                );

                $this->pr = $this->repo->find($this->banfn, $this->bnfpo);
                break;

            case 'reject':
                if ($this->pr['zzrelstatus'] === EbanRepository::STATUS_REJECTED) {
                    $this->messages->addInfo('Purchase Requisition ini sudah berstatus Rejected.', 'ZBSP', '303');

                    return;
                }

                $note = trim((string) $this->input('rejectnote', ''));

                if ($note === '') {
                    $this->messages->addError('Alasan penolakan (Reject Reason) wajib diisi.', 'ZBSP', '304');

                    return;
                }

                $this->repo->updateReleaseStatus(
                    $this->banfn,
                    $this->bnfpo,
                    EbanRepository::STATUS_REJECTED,
                    $this->session->uname(),
                    $note
                );

                $this->messages->addWarning(
                    sprintf('Purchase Requisition %s/%s telah di-Reject.', $this->banfn, $this->bnfpo),
                    'ZBSP',
                    '305'
                );

                $this->pr = $this->repo->find($this->banfn, $this->bnfpo);
                break;
        }
    }

    public function onLayout(): array
    {
        return [
            'pr'           => $this->pr,
            'banfn'        => $this->banfn,
            'bnfpo'        => $this->bnfpo,
            'statusLabels' => EbanRepository::STATUS_LABELS,
        ];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/pr-detail.php';
    }
}
