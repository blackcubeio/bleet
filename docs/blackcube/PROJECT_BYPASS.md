# PROJECT_BYPASS — blackcube/bleet

Checker findings acted by Philippe. One line per entry:
`<file> - <lineStart> - <linesCount> - <reason>`.

- src/Traits/BleetTagTrait.php - 42 - 1 - the checker reads the method class() of the tag API as a class declaration
