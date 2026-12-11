# Workshop 5 Implementation Report

## Overview

Implemented on the `Workshop5` branch, based on the merged Workshop 4 implementation.

## Implemented features

- Course search uses an authenticated JSON endpoint and Fetch API, debounces input, aborts superseded requests, and reports request failures.
- Course search results remain scoped to the signed-in user's courses; admins can search all courses.
- The student index now renders an empty table and loads student records using a separate authenticated endpoint.
- Student search and server-side pagination share the same endpoint. Previous/Next controls, debouncing, and request cancellation are handled in JavaScript.
- Dynamic table content is created with DOM APIs and `textContent`.

## Validation

- `php artisan test`: 18 tests passed, 119 assertions.
- Laravel Pint: passed for the changed PHP files.

## Screenshots

Screenshots are not included in this report. Add:

1. The course dashboard showing a filtered search result.
2. The student dashboard showing loaded rows and pagination controls.

## Submission

This report and the repository branch are ready for submission after the screenshots are added. The MST portal submission has not been made.
