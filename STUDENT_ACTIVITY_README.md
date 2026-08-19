# Hey Diddle Diddle — Student Nook (LavaLust Lab Activity)

Student: **Roy Bedoya** (Student ID 2024-00004)

> ⚠️ Some fields (Course, Year, Section, Email, Contact Number,
> Facebook/GitHub links) in `app/controllers/StudentController.php` are
> still placeholders marked `// EDIT ME`. Replace them with your real details
> before taking your submission screenshots.

Theme: **Nursery rhyme — "Hey Diddle Diddle"** (cow jumping over the moon,
starry night sky, storybook card design).

## Files added/changed

- `app/controllers/StudentController.php` — `index()` (home) and `profile()`
  (profile), both pass a `$student` array to the view.
- `app/middlewares/StudentMiddleware.php` — protects `/student/profile`.
  First visit needs `?rhyme=moonjump`; after that it's remembered in the
  session (`$_SESSION['student_access']`).
- `app/views/student/home.php` — nursery-rhyme themed home page with
  navigation. **This is the site's landing page.**
- `app/views/student/profile.php` — nursery-rhyme themed profile page that
  displays all student info received from the controller.
- `app/config/routes.php` — `/` and `/student` both load the home page
  (the stock LavaLust welcome page is no longer the site root);
  `/student/profile` uses `->middleware('student_access')`.
- `app/config/middleware.php` — registers `StudentMiddleware` under the key
  `student_access`.
- `app/config/autoload.php` — autoloads the `url` helper so `site_url()`
  works everywhere.
- `app/config/config.php` — now `require_once`s `middleware.php` at the end.
  LavaLust's core `get_config()` only ever reads `config.php`, so without
  this line the `'middlewares'` key never exists and every protected route
  throws `RuntimeException: Middleware config not found.` (This was fixed.)

## Run it

1. Copy this whole `LavaLust-dev-v4` folder into your Laragon/XAMPP `www`
   (or `htdocs`) directory.
2. Start Apache/Nginx + PHP from Laragon/XAMPP.
3. Point your browser at the `public/` folder — the **root URL shows the
   nursery-rhyme student home page directly**, e.g.
   `http://127.0.0.1/LavaLust-dev-v4/public/` or, with a vhost rooted at
   `public/`, just `http://127.0.0.1/`.
4. `/student` also works and shows the same home page; `/student/profile`
   is the protected page.

## Test it (matches Part G / Testing Requirements)

1. Go to `/` (or `/student`) → you should see the storybook home page with
   the "Hey Diddle Diddle" rhyme, a welcome message, and two nav links.
2. Click **🐄 Jump to My Profile** directly, or go straight to
   `/student/profile` **without** the rhyme word → `StudentMiddleware`
   redirects you back to `/student?denied=1`, and the home page shows a
   "the little dog laughed" denied message.
3. Click **🐄 Jump to My Profile** from the home page (it already has
   `?rhyme=moonjump` attached) → you should now reach the profile page and
   see all the student details on the storybook scroll card.
4. Reload `/student/profile` directly (no rhyme word in the URL this time)
   → it still works, because the middleware stored access in
   `$_SESSION['student_access']` on the previous successful visit.
5. Take the required screenshots (home page, profile page, denied
   redirect, `routes.php`, `StudentController.php`,
   `StudentMiddleware.php`, the view files) and put them in your
   `Lastname-Firstname.pdf` along with your render link, per the lab
   sheet's submission requirements.
