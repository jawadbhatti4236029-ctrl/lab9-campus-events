# Lab 9 notes

## Task 1: arrays

1. **What is the difference between an indexed array and an associative array?**  
   An indexed array uses numeric keys, while an associative array uses named keys. For example, a list of weekdays can use indexed keys, and an event can use keys such as `title`, `venue`, and `date`.

2. **How can an array store multiple event records?**  
   Use a multidimensional array: the outer array is the list of events, and each inner associative array stores one event's fields. A record can then be accessed, for example, with `$events[0]['title']`.

3. **What do common array functions such as `count()`, `array_sum()`, and `array_column()` do?**  
   `count()` returns the number of elements, `array_sum()` totals numeric values, and `array_column()` extracts the values for one key from an array of records.

4. **What are `explode()`, `implode()`, and `array_unique()` used for?**  
   `explode()` splits a string into an array using a delimiter; `implode()` joins array values into a string; and `array_unique()` removes duplicate values.

5. **How do the spread operator and sorting work with arrays?**  
   The spread operator (`...`) unpacks one array's values into another array. Sorting functions such as `sort()` order values; when sorting records by one field, a comparator such as `usort()` can define that field's order.

## Task 2: storage

1. **Why store events in a JSON file?**  
   JSON is a simple, human-readable format for structured data. PHP can encode event arrays as JSON and decode them again without setting up a database.

2. **What should `loadEvents()` do when the file is missing, empty, or contains invalid JSON?**  
   It should return an empty array in each case. Using `JSON_THROW_ON_ERROR` lets the code detect corrupt JSON rather than silently treating it as valid data.

3. **What does `JSON_PRETTY_PRINT` do, and why use `LOCK_EX` when saving?**  
   `JSON_PRETTY_PRINT` makes the file easier to read. `LOCK_EX` obtains an exclusive lock while writing so concurrent writes are less likely to overlap.

4. **How are event IDs generated and records found?**  
   `nextId()` finds the highest existing numeric ID and returns the next one. `findEvent()` searches the events for a matching ID and returns the event record, or `null` if no match exists.

5. **How is the JSON data file protected and how can storage be tested?**  
   The `data/.htaccess` rule denies direct web access to files in the data directory. The storage test temporarily saves an event, verifies it can be found, then restores the original records.

   - Missing-file test result: ____________________
   - Corrupt-file test result: ____________________

## Task 3: list

### Filter results

| Category | When | Search query | Result count |
|---|---|---|---|
| Workshop | Upcoming | — | __________ |
| Talk | Past | — | __________ |
| Competition | All | — | __________ |
| Social | Upcoming | __________ | __________ |

### Questions

1. **How does a GET filter form pass filter values to the events page?**  
   The browser adds the named form controls to the URL as query parameters. PHP reads them from `$_GET`, so the selected filters can be shared in a link and remain visible in the address bar.

2. **Why should category, date range, and message query values be whitelisted?**  
   A whitelist accepts only supported values and prevents unexpected query input from changing the page's behavior. Invalid values can safely fall back to the default selection or display no message.

3. **How does the event search work, and why trim the search query?**  
   The page trims leading and trailing whitespace, then uses `array_filter()` to keep records whose searchable fields contain the query. Trimming avoids whitespace alone changing the search results.

4. **Why calculate statistics before applying the filters, and how are events sorted?**  
   Statistics should describe the complete event collection, not only the currently visible subset. The filtered list is sorted with `usort()` by event date in ascending order before it is rendered.

## Task 4: add

1. **Why validate form data on the server when the browser also has input constraints?**  
   Client-side constraints improve convenience, but they can be bypassed. Server-side validation is necessary before accepting or saving submitted data.

2. **Why check the event category with a strict whitelist?**  
   A strict `in_array()` check only accepts one of the supported category strings, preventing arbitrary submitted values from being stored as categories.

3. **How does the date validation reject malformed and past dates?**  
   `DateTimeImmutable::createFromFormat('!Y-m-d', $value)` parses the required format; comparing the formatted result back to the input rejects normalized or malformed dates. Comparing the parsed date to today rejects past dates.

4. **How does escaping form values help prevent cross-site scripting (XSS)?**  
   Passing submitted values and error messages through `e()` encodes HTML special characters before they are rendered, so user input is displayed as text rather than interpreted as markup or script.

5. **What is Post-Redirect-Get, and why use it after a successful submission?**  
   Post-Redirect-Get redirects the browser after a successful POST. This avoids resubmitting the form when the user refreshes the result page.

   - DevTools validation/request observation: ____________________
   - XSS test input and rendered result: ____________________

## Task 5: delete and export

### HTTP status results

| Request | Expected status/result | Manual result |
|---|---|---|
| `GET delete.php` | `405 Method Not Allowed`, with `Allow: POST` | __________ |
| `POST delete.php` without an ID | Redirect to `events.php?msg=notfound` | __________ |
| `POST delete.php` with a non-integer ID | Redirect to `events.php?msg=notfound` | __________ |
| `POST delete.php` with an unknown ID | Redirect to `events.php?msg=notfound` | __________ |
| `POST delete.php` with an existing ID | Delete event and redirect to `events.php?msg=deleted` | __________ |

### Questions

1. **Why should event deletion accept only POST requests?**  
   Deleting data changes server state, so it should not be triggered by a link or a harmless-looking GET request. Restricting the endpoint to POST also lets it reject other methods with HTTP 405 and an `Allow: POST` header.

2. **Why validate the submitted ID and check that the event exists?**  
   Integer validation rejects malformed identifiers, and checking the stored records prevents deleting or reporting success for an event that is not present.

3. **Why use `basename()` and `is_file()` before removing a poster?**  
   `basename()` confines the constructed path to a filename inside the uploads directory, and `is_file()` ensures the target is a file before attempting to unlink it.

4. **Why write a UTF-8 BOM and use `fputcsv()` for the export?**  
   The BOM helps spreadsheet applications recognize UTF-8 text. `fputcsv()` correctly quotes and separates field values, including values containing commas or quotation marks.

## Task 6: upload

### Upload test results

| Test | Expected result | Manual result |
|---|---|---|
| Upload a valid JPEG, PNG, or WebP image no larger than 1,000,000 bytes | Image is accepted and stored with a random filename and matching extension | __________ |
| Upload an unsupported file type | Validation error; no file is stored | __________ |
| Upload an image larger than 1,000,000 bytes | Size validation error; no file is stored | __________ |
| Submit the form without selecting a poster | Event is saved with no poster | __________ |

### Questions

1. **Why check the uploaded file's MIME type instead of trusting its filename or browser-provided type?**  
   The filename and client-provided type can be forged. `finfo(FILEINFO_MIME_TYPE)` inspects the uploaded file contents to determine its MIME type.

2. **Why also call `getimagesize()` after checking the MIME type?**  
   It verifies that the file can be parsed as an image, adding a content check beyond the MIME label before the upload is accepted.

3. **Why generate a random filename and use `move_uploaded_file()`?**  
   A random name avoids collisions and does not trust user-controlled filenames. `move_uploaded_file()` only moves a file PHP received through an upload.

4. **How do the upload-directory rules improve security?**  
   Denying script execution prevents uploaded PHP-like files from running, while `Options -Indexes` prevents visitors from browsing a directory listing.

## Task 7: api

1. **What is an API endpoint, and what does the events endpoint return?**  
   An API endpoint provides data in a machine-readable format. The events endpoint returns JSON containing a count and an array of event records, with optional category and date-range filters.

2. **How does the live page load and render API data safely?**  
   It requests JSON with `fetch()`, checks the HTTP response and expected response shape, then creates DOM elements and assigns event values with `textContent`. This displays the data as text rather than interpreting it as HTML.

3. **Why return JSON content-type and `X-Content-Type-Options: nosniff` headers?**  
   The content-type identifies the response as JSON, and `nosniff` tells browsers not to guess a different content type for it.

### Attack table

| Attack | Plain-language explanation | Lab 9 mitigation |
|---|---|---|
| XSS | An attacker submits markup or script that runs when another person views the page. | Escape server-rendered values with `e()` and use `textContent` when rendering API data in the browser. |
| SQL injection | Crafted input changes the meaning of a database query. | This lab stores records in JSON and does not run SQL. If a database is added, use parameterized queries. |
| Path traversal | A filename containing path components attempts to access files outside the intended folder. | Reduce uploaded poster names with `basename()` and construct paths inside the uploads directory. |
| Unvalidated upload | A disguised or unsafe file is uploaded and may be stored or executed. | Check size, MIME type, and image data; generate a random filename; and deny script execution in uploads. |
| Direct object access / missing auth | A user changes an object ID or calls an endpoint directly to access or modify data without permission. | The lab validates IDs and checks that records exist, but does not implement user authentication or ownership checks; a deployed app must authorize each operation. |
