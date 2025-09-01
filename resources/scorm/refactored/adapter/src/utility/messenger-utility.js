const lessonStatusMap = {
    'passed': 'p',
    'completed': 'c',
    'failed': 'f',
    'incomplete': 'i',
    'browsed': 'b',
    'not attempted': 'n'
};

const exitValMap = {
    'time-out': 't',
    'suspend': 's',
    'logout': 'l',
    '': '-'
};

export const mapExitParam = (value) => exitValMap[value] || 'Unsupported Exit Value!';
export const mapLessonParam = (value) => lessonStatusMap[value] || 'unsupported lesson_status!';
