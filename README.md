# Assignment 2 – Student Registration Form

## Files
- index.html: HTML registration form (POST)
- style.css: Shared styling for the form and result
- script.js: JavaScript date limit and jQuery validation, character counter and reset
- submit.php: PHP server validation and escaped result display
- result.js: Print button on the result page
- jquery.min.js: Local jQuery library (MIT license)
- Dockerfile: PHP/Apache image for cloud hosting
- .dockerignore: Excludes unnecessary files from the Docker build context

## Run locally (XAMPP on Windows)
1. Install XAMPP (https://www.apachefriends.org/).
2. Create C:\xampp\htdocs\registration-form and copy the extracted project files into it.
3. Open XAMPP Control Panel and start Apache. MySQL is not required.
4. Visit http://localhost/registration-form/ in your browser. Do not double-click the HTML file for PHP testing.
5. Fill the form with sample data and submit. The formatted result appears via PHP.
If Apache uses port 8080, visit http://localhost:8080/registration-form/ instead.

Alternative if PHP is installed and on PATH: open a terminal in the project directory, run `php -S localhost:8000`, and visit http://localhost:8000/.

## Upload to GitHub
Create a public repository named registration-form. Upload all extracted files directly to its root (including Dockerfile; .dockerignore is optional), then commit to main.

## Deploy to Render
GitHub Pages cannot execute PHP. Use Render for the live app while GitHub stores the code.
1. Open https://dashboard.render.com/ and sign in with GitHub.
2. Choose New > Web Service. Connect the registration-form repository (grant access if prompted).
3. Set Name to a unique name, Branch to main, Root Directory blank, Language/Runtime to Docker. Choose Free instance if available. Leave Dockerfile Path at its default (./Dockerfile) and Docker Command blank.
4. Click Deploy Web Service / Create Web Service. Wait for the deployment to report Live.
5. Open the generated https://YOUR-SERVICE.onrender.com URL shown in the dashboard. Test submission.

Free services may sleep after inactivity and take time to wake. Open and test before the internal evaluation. No database is necessary for this assignment: PHP validates and displays the submission without intentionally persisting it. Do not enter real sensitive data on a public demo.

## Sample test data
Name: Demo Student; Email: student@example.com; Phone: 9876543210; DOB: 2004-05-15; Gender: Prefer not to say; Course: B.E. - CSE; Semester: 5; Address: Sample Address, Bengaluru. Check confirmation and submit. Also test invalid input and Clear Form.
