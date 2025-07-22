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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Form for editing block_bloquecerolegacy instances
 *
 * @package    block_bloquecerolegacy
 * @copyright  2025 YOUR NAME <your@email.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_bloquecerolegacy_edit_form extends block_edit_form {

    /**
     * Form fields specific to this type of block
     *
     * @param MoodleQuickForm $mform
     */
    protected function specific_definition($mform) {
        global $COURSE, $DB, $USER;

        $mform->addElement('header', 'configheader', get_string('blocksettings', 'block'));
        // Campo para la URL de la guía docente.
        $mform->addElement('text', 'config_guide_url', get_string('guide_url', 'block_bloquecerolegacy'));
        $mform->setType('config_guide_url', PARAM_URL);
        $mform->setDefault('config_guide_url', '');
        $mform->addHelpButton('config_guide_url', 'guide_url', 'block_bloquecerolegacy');

        // --- Selector de foro para el tablón de anuncios ---
        $forumsnews = [];
        if (!empty($COURSE->id)) {
            $records = $DB->get_records('forum', ['course' => $COURSE->id]);
            foreach ($records as $forum) {
                if ($forum->type === 'news') {
                    // Solo incluir foros de tipo 'news' (anuncios).
                    $forumsnews[$forum->id] = format_string($forum->name);
                }
            }
        }
        // Obtener todos los foros del curso.
        $forums = [];
        if (!empty($COURSE->id)) {
            $records = $DB->get_records('forum', ['course' => $COURSE->id]);
            foreach ($records as $forum) {
                if ($forum->type == 'news') {
                    // Excluir foros de tipo 'news' (anuncios).
                    continue;
                }
                $forums[$forum->id] = format_string($forum->name);
            }
        }
        $mform->addElement('select', 'config_forumid', get_string('forum_announcement', 'block_bloquecerolegacy'), $forumsnews);
        $mform->setDefault('config_forumid', '');
        $mform->addHelpButton('config_forumid', 'forum_announcement', 'block_bloquecerolegacy');

        // Selector de foro para tutorías
        $mform->addElement('select', 'config_forumtutoriasid', get_string('forum_tutorias', 'block_bloquecerolegacy'), $forums);
        $mform->setDefault('config_forumtutoriasid', '');
        $mform->addHelpButton('config_forumtutoriasid', 'forum_tutorias', 'block_bloquecerolegacy');

        // Selector de foro para estudiantes
        $mform->addElement('select', 'config_forumestudiantesid', get_string('forum_estudiantes', 'block_bloquecerolegacy'), $forums);
        $mform->setDefault('config_forumestudiantesid', '');
        $mform->addHelpButton('config_forumestudiantesid', 'forum_estudiantes', 'block_bloquecerolegacy');

        // Campo de texto grande para horario, tutorías y teléfono.
        $mform->addElement('editor', 'config_contactinfo', get_string('contactinfo', 'block_bloquecerolegacy'), ['rows' => 6, 'cols' => 50]);
        $mform->setType('config_contactinfo', PARAM_CLEANHTML);
        $mform->addHelpButton('config_contactinfo', 'contactinfo', 'block_bloquecerolegacy');
    }
}
