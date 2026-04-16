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
 * Strings for component 'aiprovider_gemini', language 'pt_br', version '4.5'.
 *
 * @package     aiprovider_gemini
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action:generate_image:endpoint'] = 'API endpoint';
$string['action:generate_image:model'] = 'Modelo de IA';
$string['action:generate_image:model_desc'] = 'O modelo utilizado para gerar imagens a partir de solicitações do usuário.';
$string['action:generate_image:systeminstruction'] = 'Instrução do Sistema';
$string['action:generate_image:systeminstruction_desc'] = 'Esta instrução é enviada ao modelo de IA juntamente com o comando do usuário. Não é recomendável editar esta instrução, a menos que seja absolutamente necessário.';
$string['action:generate_text:endpoint'] = 'Endpoint da API';
$string['action:generate_text:model'] = 'Modelo de IA';
$string['action:generate_text:model_desc'] = 'O modelo utilizado para gerar a resposta em texto.';
$string['action:generate_text:systeminstruction'] = 'Instrução do Sistema';
$string['action:generate_text:systeminstruction_desc'] = 'Esta instrução é enviada ao modelo de IA juntamente com o comando do usuário. Não é recomendável editar esta instrução, a menos que seja absolutamente necessário.';
$string['action:summarise_text:endpoint'] = 'Endpoint da API';
$string['action:summarise_text:model'] = 'Modelo de IA';
$string['action:summarise_text:model_desc'] = 'O modelo utilizado para resumir o texto fornecido.';
$string['action:summarise_text:systeminstruction'] = 'Instrução do Sistema';
$string['action:summarise_text:systeminstruction_desc'] = 'Esta instrução é enviada ao modelo de IA juntamente com o comando do usuário. Não é recomendável editar esta instrução, a menos que seja absolutamente necessário.';
$string['apikey'] = 'Chave Gemini API';
$string['enableglobalratelimit'] = 'Definir um limite de uso para todo o site.';
$string['enableglobalratelimit_desc'] = 'Limitar o número de solicitações que o provedor da API Gemini pode receber em todo o site a cada hora.';
$string['enableuserratelimit'] = 'Definir o limite de uso de usuários.';
$string['enableuserratelimit_desc'] = 'Limitar o número de solicitações que cada usuário pode fazer ao provedor da API Gemini por hora.';
$string['getallmodels_error'] = 'Você precisa inserir a chave da API primeiro.';
$string['globalratelimit'] = 'Número máximo de solicitações para todo o site';
$string['globalratelimit_desc'] = 'Número de solicitações permitidas por hora para todo o site.';
$string['pluginname'] = 'Provedor Gemini API';
$string['privacy:metadata'] = 'O plugin provedor da API Gemini não armazena nenhum dado pessoal.';
$string['privacy:metadata:aiprovider_gemini:externalpurpose'] = 'Essas informações são enviadas para a API do Gemini para que uma resposta seja gerada. As configurações da sua conta Gemini podem alterar a forma como o Gemini armazena e retém esses dados. Nenhum dado do usuário é enviado explicitamente para o Gemini ou armazenado no Moodle LMS por este plugin.';
$string['privacy:metadata:aiprovider_gemini:model'] = 'O modelo utilizado para gerar a resposta.';
$string['privacy:metadata:aiprovider_gemini:numberimages'] = 'Ao gerar imagens, o número de imagens usadas na resposta.';
$string['privacy:metadata:aiprovider_gemini:prompttext'] = 'O texto inserido pelo usuário usado para gerar a resposta.';
$string['privacy:metadata:aiprovider_gemini:responseformat'] = 'Ao gerar imagens, o formato da resposta.';
$string['userratelimit'] = 'Número máximo de solicitações por usuário';
$string['userratelimit_desc'] = 'Número de solicitações permitidas por hora, por usuário.';
