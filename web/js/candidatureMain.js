
import { studentIdReplace } from './modules/student-id.js';
import { initCandidatureSelect } from './modules/candidature-selects.js';
import { initBtnLoader } from './modules/button-loader.js';

document.addEventListener('DOMContentLoaded', function () {
    studentIdReplace();
    initCandidatureSelect();
    initBtnLoader('formCandidature');
});