<?php
// This file is part of Moodle - http://moodle.org/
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
 * Portuguese (Brazil) strings.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'Recallify';
$string['modulename'] = 'Prática espaçada Recallify';
$string['modulenameplural'] = 'Práticas espaçadas Recallify';
$string['modulename_help'] = 'Crie cartões de estudo originais e permita que cada aluno pratique com intervalos adaptativos. O progresso é individual e continua entre navegadores e dispositivos.';
$string['pluginadministration'] = 'Administração do Recallify';
$string['recallify:addinstance'] = 'Adicionar atividade Recallify';
$string['recallify:view'] = 'Visualizar atividade Recallify';
$string['recallify:review'] = 'Estudar cartões Recallify';
$string['recallify:managecards'] = 'Gerenciar cartões Recallify';
$string['recallify:viewreports'] = 'Visualizar relatórios de alunos';
$string['scheduling'] = 'Prática espaçada';
$string['newperday'] = 'Novos cartões por dia';
$string['newperday_help'] = 'Quantidade máxima de cartões inéditos apresentados por dia a cada aluno. Use zero para desativar novos cartões.';
$string['reviewsperday'] = 'Revisões por dia';
$string['learningsteps'] = 'Etapas de aprendizagem (minutos)';
$string['learningsteps_help'] = 'De um a cinco valores em minutos, separados por vírgula, entre 1 e 1440. Exemplo: 1,10 apresenta o cartão após um minuto e novamente após dez minutos.';
$string['maxinterval'] = 'Intervalo máximo (dias)';
$string['defaultsetting'] = 'Padrão para novas atividades.';
$string['invalidlimit'] = 'Informe um valor dentro do limite diário documentado.';
$string['invalidinterval'] = 'Informe um intervalo entre 1 e 36500 dias.';
$string['invalidsteps'] = 'Use de um a cinco valores entre 1 e 1440 minutos, separados por vírgula.';
$string['managecards'] = 'Gerenciar cartões';
$string['addcard'] = 'Adicionar cartão';
$string['editcard'] = 'Editar cartão';
$string['deletecard'] = 'Excluir cartão';
$string['confirmdeletecard'] = 'Excluir este cartão e todos os estados e revisões dos alunos associados a ele?';
$string['front'] = 'Pergunta';
$string['back'] = 'Resposta';
$string['tags'] = 'Etiquetas';
$string['tags_help'] = 'Etiquetas opcionais separadas por vírgula para organizar a lista.';
$string['suspended'] = 'Suspenso';
$string['suspended_help'] = 'Cartões suspensos permanecem na atividade, mas não entram nas sessões.';
$string['cardcreated'] = 'Cartão criado.';
$string['cardupdated'] = 'Cartão atualizado.';
$string['carddeleted'] = 'Cartão excluído.';
$string['nocards'] = 'Nenhum cartão foi criado.';
$string['searchcards'] = 'Buscar perguntas, respostas ou etiquetas';
$string['study'] = 'Estudar agora';
$string['continue'] = 'Continuar';
$string['startsession'] = 'Iniciar sessão de estudo';
$string['finishsession'] = 'Encerrar sessão';
$string['showanswer'] = 'Mostrar resposta';
$string['again'] = 'De novo';
$string['hard'] = 'Difícil';
$string['good'] = 'Bom';
$string['easy'] = 'Fácil';
$string['again_help'] = 'Não me lembrei da resposta. Repetir em breve.';
$string['hard_help'] = 'Lembrei com bastante dificuldade.';
$string['good_help'] = 'Lembrei corretamente com esforço normal.';
$string['easy_help'] = 'Lembrei imediatamente e com confiança.';
$string['sessioncomplete'] = 'Não há mais cartões disponíveis dentro dos limites de hoje.';
$string['sessionfinished'] = 'Sessão encerrada.';
$string['sessionprogress'] = '{$a} respostas nesta sessão';
$string['due'] = 'Pendentes';
$string['new'] = 'Novo';
$string['learning'] = 'Aprendendo';
$string['review'] = 'Revisão';
$string['relearning'] = 'Reaprendendo';
$string['retention'] = 'Recordação bem-sucedida (30 dias)';
$string['retentionall'] = 'Recordação bem-sucedida (todo o período)';
$string['reviews30'] = 'Revisões (30 dias)';
$string['duetoday'] = 'Pendentes agora';
$string['newtoday'] = 'Novos disponíveis';
$string['totalcards'] = 'Total de cartões';
$string['studiedcards'] = 'Cartões estudados';
$string['forecast'] = 'Previsão para sete dias';
$string['today'] = 'Hoje';
$string['day'] = 'Dia';
$string['scheduled'] = 'Cartões agendados';
$string['reports'] = 'Relatórios de alunos';
$string['student'] = 'Aluno';
$string['reviews'] = 'Revisões';
$string['lapses'] = 'Falhas';
$string['lastreviewed'] = 'Última revisão';
$string['never'] = 'Nunca';
$string['noreportdata'] = 'Ainda não há atividade de alunos.';
$string['privacy:metadata:recallify_state'] = 'Estado atual do agendamento para cada aluno e cartão.';
$string['privacy:metadata:recallify_state:userid'] = 'Usuário Moodle proprietário do estado.';
$string['privacy:metadata:recallify_state:due'] = 'Data e hora da próxima revisão.';
$string['privacy:metadata:recallify_state:status'] = 'Estado de aprendizagem e valores de agendamento.';
$string['privacy:metadata:recallify_state:firstseen'] = 'Momento em que o cartão foi estudado pela primeira vez.';
$string['privacy:metadata:recallify_state:lastreviewed'] = 'Momento da resposta mais recente do aluno.';
$string['privacy:metadata:recallify_sessions'] = 'Sessões de estudo do aluno.';
$string['privacy:metadata:recallify_sessions:userid'] = 'Usuário Moodle proprietário da sessão.';
$string['privacy:metadata:recallify_sessions:startedat'] = 'Início da sessão.';
$string['privacy:metadata:recallify_sessions:finishedat'] = 'Encerramento da sessão.';
$string['privacy:metadata:recallify_sessions:reviews'] = 'Contadores de respostas e recordações bem-sucedidas.';
$string['privacy:metadata:recallify_sessions:duration'] = 'Tempo total de resposta informado para a sessão.';
$string['privacy:metadata:recallify_logs'] = 'Histórico de respostas e mudanças de agendamento.';
$string['privacy:metadata:recallify_logs:userid'] = 'Usuário Moodle que enviou a resposta.';
$string['privacy:metadata:recallify_logs:rating'] = 'Autoavaliação da recordação.';
$string['privacy:metadata:recallify_logs:duration'] = 'Tempo de resposta informado pelo navegador do aluno.';
$string['privacy:metadata:recallify_logs:reviewedat'] = 'Data e hora da resposta.';
$string['eventcoursemoduleviewed'] = 'Atividade Recallify visualizada';
$string['eventcardcreated'] = 'Cartão Recallify criado';
$string['eventcardupdated'] = 'Cartão Recallify atualizado';
$string['eventcarddeleted'] = 'Cartão Recallify excluído';
$string['eventcardreviewed'] = 'Cartão Recallify revisado';
$string['invalidcard'] = 'O cartão solicitado não pertence a esta atividade.';
$string['invalidsession'] = 'A sessão é inválida, expirou ou já foi encerrada.';
$string['invalidrating'] = 'Escolha uma avaliação válida.';
$string['reviewlimit'] = 'O limite de revisões de hoje foi atingido.';
$string['minutes'] = '{$a} min';
$string['days'] = '{$a} d';
$string['answerrecorded'] = 'Resposta registrada.';
