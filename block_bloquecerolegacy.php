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
 * Block Bloque cero legacy
 *
 * Documentation: {@link https://moodledev.io/docs/apis/plugintypes/blocks}
 *
 * @package    block_bloquecerolegacy
 * @copyright  2025 YOUR NAME <your@email.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


class block_bloquecerolegacy extends block_base {

    /**
     * Block initialisation
     */
    public function init() {
        $this->title = get_string('pluginname', 'block_bloquecerolegacy');
    }

    /**
     * Get content
     *
     * @return stdClass
     */
    public function get_content() {
        global $COURSE, $OUTPUT, $DB, $PAGE;
        $fondo_cabecera_img = new moodle_url('/blocks/bloquecerolegacy/pix/header_bg.png');
        $nombre_asignatura = format_string($COURSE->fullname);
        $color = get_config('block_bloquecerolegacy', 'color');
        $context = context_course::instance($COURSE->id);
        $professors = get_role_users(3, $context, false, 'u.id, u.firstname, u.lastname, u.email, u.firstnamephonetic, u.lastnamephonetic, u.middlename, u.alternatename'); // 3 is the editingteacher roleid by default

        // Oculta el bloque si no estamos en la página principal del curso (ni en weeks ni en topics)
        $pagetype = $PAGE->pagetype;
        if ($pagetype !== 'course-view-weeks' && $pagetype !== 'course-view-topics' && $pagetype !== 'course-view') {
            return null;
        }

        if ($this->content !== null) {
            return $this->content;
        }
        $this->content = new stdClass;

        $this->content->text =
            '<div class="bloquecerolegacy-wrapper">' .
            '<div style="position: relative; display: inline-block; width: 100%;">' .
            '<img src="' . $fondo_cabecera_img . '" alt="Fondo" class="bloquecero-header-bg-img" style="width:100%;height:auto;display:block;border-radius:12px 12px 0 0;">' .
            '<span class="bloquecero-header-title" style="position: absolute; top: 50%; left: 0; transform: translateY(-50%); font-weight: bold; font-size: clamp(1.2em, 4vw, 2.5em); margin-left: 16px; color: ' . $color . ';">' . $nombre_asignatura . '</span>' .
            '</div>' .
            '<div style="text-align: center; line-height: 2;">' .
            (count($professors) > 1 ? '<strong>Profesores/as: </strong>' : '<strong>Profesor/a: </strong>') .
            implode(', ', array_map(function($prof) {
            return '<strong>' . fullname($prof) . '</strong>';
            }, $professors)) . '<br>' .
            'Correo electrónico: ' . implode(', ', array_map(function($prof) {
                return '<a href="mailto:' . s($prof->email) . '">' . s($prof->email) . '</a>';
            }, $professors)) . '<br>' .
            (!empty($this->config) && !empty($this->config->contactinfo) && !empty($this->config->contactinfo['text']) ? $this->config->contactinfo['text'] : '') .
            '</div>';

        // Añadir enlace a la Guía Docente si está configurado.
        $guideurl = !empty($this->config) && !empty($this->config->guide_url) ? trim($this->config->guide_url) : '';
        if (!empty($guideurl)) {
            $linkiconurl = $OUTPUT->image_url('i/link');
            $linkicon = '<img src="' . $linkiconurl . '" alt="" style="width: 1em; height: 1em; vertical-align: middle; margin-right: 6px;">';
            $this->content->text .= '<div style="margin-top: 1em; display: flex; align-items: center; gap: 0.5em; justify-content: center;">' .
            $linkicon .
            '<a href="' . s($guideurl) . '" target="_blank" rel="noopener" style="text-decoration: none; font-size: 1.1em;">Guía docente de la asignatura</a>' .
            '</div>';
        }
        if (!empty($this->config)) {
            // ID del foro desde la configuración del bloque
            $forumid = $this->config->forumid;
            // ID del foro desde la configuración del bloque
            $forumtutoriasid = $this->config->forumtutoriasid;
            // ID del foro desde la configuración del bloque
            $forumestudiantesid = $this->config->forumestudiantesid;
        }


        // Añadir enlaces a los foros en horizontal, responsive.
        $this->content->text .= '<div style="margin-top: 1em; display: flex; gap: 1em; flex-wrap: wrap; justify-content: center;">';

        $forumlinks = [];

        if (!empty($forumid)) {
            $forum = $DB->get_record('forum', array('id' => $forumid));
            if ($forum) {
                $cmforum = get_coursemodule_from_instance('forum', $forumid, $COURSE->id);
                $count_novedades = forum_get_discussions_unread($cmforum);

                $forumurl = new moodle_url('/mod/forum/view.php', array('id' => $cmforum->id));
                $badge = '';
                if (!empty($count_novedades)) {
                    $badge = '<span style="display:inline-block; background:#e53935; color:#fff; border-radius:50%; min-width:1.7em; height:1.7em; line-height:1.7em; font-size:0.95em; font-weight:bold; vertical-align:middle; margin-left:0.5em; text-align:center;">' . array_sum($count_novedades) . '</span>';
                }
                $forumlinks[] = '<a href="' . $forumurl . '" style="flex:1 1 200px; min-width:150px; text-align:center; padding:0.7em 1em; border-radius:8px; background:#f5f5f5; text-decoration:none; font-weight:bold; box-shadow:0 1px 4px rgba(0,0,0,0.07);">' . format_string($forum->name) . $badge . '</a>';
            }
        }

        if (!empty($forumtutoriasid)) {
            $forum = $DB->get_record('forum', array('id' => $forumtutoriasid));
            if ($forum) {
                $cmforum = get_coursemodule_from_instance('forum', $forumtutoriasid, $COURSE->id);
                $count_tutorias = forum_get_discussions_unread($cmforum);
                $forumurl = new moodle_url('/mod/forum/view.php', array('id' => $cmforum->id));
                $badge = '';
                if (!empty($count_tutorias)) {
                    $badge = '<span style="display:inline-block; background:#e53935; color:#fff; border-radius:50%; min-width:1.7em; height:1.7em; line-height:1.7em; font-size:0.95em; font-weight:bold; vertical-align:middle; margin-left:0.5em; text-align:center;">' . array_sum($count_tutorias) . '</span>';
                }
                $forumlinks[] = '<a href="' . $forumurl . '" style="flex:1 1 200px; min-width:150px; text-align:center; padding:0.7em 1em; border-radius:8px; background:#f5f5f5; text-decoration:none; font-weight:bold; box-shadow:0 1px 4px rgba(0,0,0,0.07);">' . format_string($forum->name) . $badge . '</a>';
            }
        }

        if (!empty($forumestudiantesid)) {
            $forum = $DB->get_record('forum', array('id' => $forumestudiantesid));
            if ($forum) {
                $cmforum = get_coursemodule_from_instance('forum', $forumestudiantesid);
                $count_estudiantes = forum_get_discussions_unread($cmforum);
                $forumurl = new moodle_url('/mod/forum/view.php', array('id' => $cmforum->id));
                $badge = '';
                if (!empty($count_estudiantes)) {
                    $badge = (isset($count_estudiantes) && is_array($count_estudiantes) && array_sum($count_estudiantes) > 0
                                ? ' <span style="display:inline-block;min-width:22px;height:22px;line-height:22px;background:#B7C65C;color:#fff;font-weight:600;font-size:0.98em;border-radius:50%;text-align:center;margin-left:7px;vertical-align:middle;">' . array_sum($count_estudiantes) . '</span>'
                                : '') ;
                }
                $forumlinks[] = '<a href="' . $forumurl . '" style="flex:1 1 200px; min-width:150px; text-align:center; padding:0.7em 1em; border-radius:8px; background:#f5f5f5; text-decoration:none; font-weight:bold; box-shadow:0 1px 4px rgba(0,0,0,0.07);">' . format_string($forum->name) . $badge . '</a>';
            }
        }

        $this->content->text .= implode('', $forumlinks);

        $this->content->text .= '</div>';

        $this->content->text .= '</div>'; // Cierra el div de la clase bloquecerolegacy-wrapper
        
        return $this->content;
    }

    public function has_config() {
        return true;
    }

    public function hide_header() {
        return true;
    }
}
