<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Strings for component 'block_clampmail', language 'pt_br', version '4.5'.
 *
 * @package     block_clampmail
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['actions'] = 'Ações';
$string['add_all'] = 'Adicionar todos';
$string['add_button'] = 'Adicionar';
$string['all_groups'] = 'Todos os grupos';
$string['allowstudents'] = 'Permitir que estudantes usem o CLAMPMail';
$string['alternate'] = 'E-mails alternativos';
$string['alternate_activated'] = 'E-mail alternativo {$a->address} agora pode ser usado em {$a->course}.';
$string['alternate_activation_status'] = 'Status de ativação';
$string['alternate_approved'] = 'Aprovado';
$string['alternate_body'] = '<p>
{$a->fullname} adicionou {$a->address} como um remetente alternativo para {$a->course}.
</p>

<p>
O propósito desse e-mail é verificar que esse endereço existe e que o seu proprietário tem as permissões apropriadas no Moodle.
</p>

<p>
Se você deseja completar o processo de verificação, por favor continue clicando no url a seguir: {$a->url}.
</p>

<p>
Se a descrição desse e-mail não faz sentido para você, então você pode tê-lo recebido por engano. Simplesmente desconsidere a mensagem.
</p>

Obrigado.';
$string['alternate_delete_confirm'] = 'Tem certeza que quer excluir {$a->address}? Essa ação não pode ser desfeita.';
$string['alternate_failure'] = 'Não foi possível enviar um email para {$a->address}. Por favor, verifique que o endereço {$a->address} existe e tente de novo.';
$string['alternate_invalid'] = 'O link de ativação não é mais válido para {$a->address}. Continue para reenviar o link de ativação.';
$string['alternate_new'] = 'Adicionar endereço alternativo';
$string['alternate_saved'] = 'O endereço alternativo {$a->address} foi salvo.';
$string['alternate_subject'] = 'Verificação de e-mail alternativo';
$string['alternate_success'] = 'Um e-mail de verificação do endereço foi enviado para  {$a->address}. As instruções sobre como ativar esse endereço estão na mensagem.';
$string['alternate_waiting'] = 'Aguardando';
$string['are_you_sure'] = 'Tem certeza que quer excluir {$a->title}? Essa ação não pode ser desfeita.';
$string['attachment'] = 'Anexo(s)';
$string['clampmail:addinstance'] = 'Adicionar um novo bloco CLAMPMail';
$string['email'] = 'E-mail';
