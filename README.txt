CAMPUSCONNECT - redesigned student portal
A split-panel teal and cream design with a live form completion meter.

WEB TECHNOLOGY - PROGRAMMING ASSIGNMENT 2
Student Registration Form

FILES
index.php   : HTML registration form; PHP sets the maximum birth date.
process.php : Receives POST data, validates it and displays the details safely.
style.css   : Responsive design, formatted confirmation and print styling.
script.js   : JavaScript validation and jQuery interaction (USN uppercase,
              field highlighting and clearing error messages).
README.txt  : Instructions and viva notes.

RUN LOCALLY USING XAMPP (Windows)
1. Install XAMPP from https://www.apachefriends.org/ if needed.
2. Copy the entire Assignment2_Student_Registration folder into C:\xampp\htdocs.
3. Open XAMPP Control Panel and start Apache. MySQL is not required.
4. Open http://localhost/Assignment2_Student_Registration/ in your browser.
5. Fill the form with sample information, click Submit Registration and check
   the success page. Test Reset, invalid input, Print Details and Back.
   If Apache uses another port, include it in the URL, e.g. localhost:8080.
Alternative if PHP CLI is installed: open a terminal in the project folder,
run php -S localhost:8000 and open http://localhost:8000/.
Do not double-click index.php: PHP needs a server.

HOST ONLINE
Use PHP-supported hosting such as InfinityFree, not GitHub Pages.
Create a hosting account and subdomain, open its file manager, and upload
index.php, process.php, style.css and script.js to the site's htdocs folder.
Keep the files together. Open your assigned domain and test submission.
You may also upload the source files to a separate GitHub repository.

VIVA QUESTIONS
1. What is HTML? It defines the structure and fields of the form.
2. What is CSS? It controls colors, spacing, layout and responsive design.
3. What is JavaScript? It validates form values in the browser before sending.
4. What is jQuery? A JavaScript library that simplifies DOM and event handling.
5. What is PHP? A server-side scripting language that receives and processes data.
6. Why POST? It sends form values in the HTTP request body, not the URL query.
7. Why server validation? Browser validation can be bypassed.
8. Why htmlspecialchars? It escapes submitted text to prevent HTML execution.
9. Why no database? The assignment only asks to display or print submitted data.
10. Why not GitHub Pages? It serves static files and does not execute PHP.

NOTES
jQuery loads from a CDN and needs internet access. Native validation and PHP
still work without it. No data is saved by the application. Use dummy details
for demonstration, especially on public hosting. Use HTTPS for submissions.
