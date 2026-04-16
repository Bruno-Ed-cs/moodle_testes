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
 * Strings for component 'local_kopere_wpbridge', language 'pt_br', version '4.5'.
 *
 * @package     local_kopere_wpbridge
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['actions'] = 'Ações';
$string['adminnotification_body'] = 'Foi detectado um problema na ponte WooCommerce.

{$a}';
$string['adminnotification_subject'] = 'Problema do WP Bridge';
$string['back'] = 'Voltar';
$string['dashboard_laststatus'] = 'Status da conexão';
$string['dashboard_mappingcount'] = 'Mapeamentos';
$string['dashboard_openui'] = 'Mapeamentos abertos';
$string['dashboard_pendingcount'] = 'Itens pendentes';
$string['dashboard_processedcount'] = 'Itens processados';
$string['dashboard_settings'] = 'Configurações';
$string['dashboard_subtitle'] = 'Sincronizar vendas concluídas em cursos e coortes do Moodle.';
$string['dashboard_title'] = 'Ponte WooCommerce para Moodle';
$string['error_configmissing'] = 'As configurações do WooCommerce estão incompletas.';
$string['error_invalidsignature'] = 'Assinatura do webhook do WooCommerce inválida.';
$string['error_invalidwebhooktoken'] = 'Token de webhook inválido.';
$string['error_missingemail'] = 'O pedido não inclui o e-mail do cliente.';
$string['error_missingorderid'] = 'Faltando ID do pedido do WooCommerce.';
$string['error_nomanualenrol'] = 'Não foi encontrada uma instância de matrícula manual ativa no curso.';
$string['error_nomapping'] = 'Não foi encontrada uma correspondência ativa para este produto.';
$string['manage'] = 'Gerenciar a ponte WooCommerce';
$string['mapping_add'] = 'Adicionar mapeamento';
$string['mapping_cohort'] = 'Coorte';
$string['mapping_course'] = 'Curso';
$string['mapping_delete'] = 'Excluir mapeamento';
$string['mapping_delete_confirm'] = 'Você realmente deseja excluir este mapeamento?';
$string['mapping_deleted'] = 'Mapeamento excluído com sucesso.';
$string['mapping_edit'] = 'Editar mapeamento';
$string['mapping_enabled'] = 'Habilitado';
$string['mapping_itemtype'] = 'Tipo de destino';
$string['mapping_itemtype_cohort'] = 'Coorte';
$string['mapping_itemtype_course'] = 'Curso';
$string['mapping_missingcohort'] = 'Selecione uma coorte para o mapeamento de coorte.';
$string['mapping_missingcourse'] = 'Selecione um curso para o mapeamento do curso.';
$string['mapping_productid'] = 'ID do produto WooCommerce';
$string['mapping_role'] = 'Papel para matrícula no curso';
$string['mapping_saved'] = 'Mapeamento salvo com sucesso.';
$string['mappings'] = 'Mapeamentos';
$string['messageprovider_syncnotification'] = 'Notificações do WP Bridge';
$string['ordernotification_body'] = 'Olá {$a->firstname},

Seu pedido {$a->orderid} foi processado com sucesso.

Acesso aplicado:
{$a->items}

Agora você pode acessar o Moodle em:
{$a->siteurl}

Atenciosamente,
{$a->sitename}';
$string['ordernotification_subject'] = 'Seu acesso ao Moodle está pronto';
$string['pluginname'] = 'Kopere WP Bridge';
$string['privacy:metadata'] = 'O plugin armazena dados de pedidos do WooCommerce para o processamento de matrículas no Moodle.';
$string['savechanges'] = 'Salvar alterações';
$string['settings_consumerkey'] = 'Chave do consumidor';
$string['settings_consumersecret'] = 'Segredo do consumidor';
$string['settings_debug'] = 'Modo de depuração';
$string['settings_notconfigured'] = 'A conexão ainda não está configurada.';
$string['settings_section'] = 'Conexão com WooCommerce';
$string['settings_statusheading'] = 'Último teste de conexão';
$string['settings_storeurl'] = 'URL do WooCommerce';
$string['settings_storeurl_desc'] = 'Exemplo: https://exemplo.com';
$string['settings_testfailed'] = 'Falha no teste de conexão: {$a}';
$string['settings_testok'] = 'Conexão verificada com sucesso e a verificação do webhook foi concluída.';
$string['settings_webhookheading'] = 'Endpoint do webhook';
$string['settings_webhookheading_desc'] = 'Use esta URL no WooCommerce. O token é sempre exigido na string de consulta.';
$string['settings_webhookurl'] = 'URL do webhook';
$string['status_error'] = 'Erro';
$string['status_failed'] = 'Falhou';
$string['status_ignored'] = 'Ignorado';
$string['status_ok'] = 'OK';
$string['status_pending'] = 'Pendente';
$string['status_processed'] = 'Processado';
$string['task_syncorders'] = 'Sincronizar pedidos concluídos do WooCommerce';
$string['wpbridge'] = 'WP Bridge';
