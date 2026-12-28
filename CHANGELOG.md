# Change Log

## 5.0.1
## Changed
- converting a file requires write access, and the new file name is built on the server and keeps the dots of the name
- backend requests with a link without a document key no longer load a file
- renaming a document and saving a copy from the editor require a logged-in user, renaming a missing document returns 404
- share links accept only the view and edit modes
- document formats are cached instead of being parsed on every call
- saving a document is accepted only from editors opened for editing or form filling and only from the ONLYOFFICE Docs address; documents open in the editor during the update must be reopened to be saved
- in maintenance mode, backend requests from ONLYOFFICE Docs no longer log in the administrator who opened the document
- fixed cross-site scripting through file names in the Convert dialog
- uninstalling the module removes the onlyoffice_key_lock column of the file table
- invalid requests to save as, rename and the backend links return 400, 403 or 404 instead of 500
- create, view and edit actions are shown only after the ONLYOFFICE Docs address is set
- creating a document accepts only the extensions that have a blank template
- documents are streamed to ONLYOFFICE Docs instead of being loaded into memory, so large files open
- fixed users with view-only access being able to create an edit share link; existing share links are not changed
- sharing a document requires write access, and the restricted form filling mode applies only to ONLYOFFICE forms
- saving a document and saving a copy accept only http and https links to the host and port of ONLYOFFICE Docs; for a relative Docs address they are taken from the HumHub base URL

## 5.0.0
## Added
- openInNewTab admin setting to open the editor in a new tab instead of a modal
- opening file location from editor in tab
- plugin description and useful links in admin settings

## Changed
- compatible with HumHub 1.19
- update Command service address
- updated formats icons
- display empty jwt warning if jwt secret is disabled
- removed inline javascript due to csp script-src nonce-restrictions
- always open editor in new tab on mobile
- fixed editor rendered inline without modal when an open link is followed via pjax, e.g. a link posted in a stream entry
- prevent page reload on opening the editor when the content security policy blocks eval
- fixed cross-site scripting in mention notifications (CVE-2026-135088)
- fixed mentions for users who can read a file and open it through an edit share link
- fixed closing the Share dialog opening the document in a second tab when the editor is opened in a new tab

## 4.0.0
## Changed
- compatible with HumHub 1.18

## 3.3.0
## Added
- diagram documentType for vsdx, vssx, vstx, vsdm, vssm, vstm
- view odg, md
- edit xlsb
- support hwp, hwpx, pages, numbers, key formats
- shardkey param to url for requests to Docs API and Conversion API
- missing translations
- pagination for users for mentions, including permission checks

## Changed
- URL for requests to Conversion API
- fixed file creation in the cfiles folder with insufficient permissions
- hide plugin file handlers from users without sufficient permissions in cfiles page

## 3.2.0
## Added
- default empty templates
- ar-SA, eu-ES, fi-FI, he-IL, nb-NO, sl-SL and sr-Cyrl-RS empty file templates
- jwt expire configuration

## Changed
- creating and editing pdf form
- updated list of supported formats
- demo server address changed

## 3.1.0
## Changed
- HumHub 1.15 compatibility
- hide close button for share-modal
- refresh file key after uploading new file version

## 3.0.0
## Added
- editor customization
- validation of server settings on the settings page
- renaming from editor
- keep intermediate versions when editing (forcesave)
- connect to the demo server
- trial period of 30 days for the demo server
- transfer user region in conversion
- editable extensions on the settings page
- mentioning users in comments
- bookmarks
- `es`, `zh` translations
- Chinese (Traditional, Taiwan) empty file templates
- the ability to change the JWT header

## 2.4.0
## Added
- certificate verification setting
- check unsaved changes before closing
- Turkish and Galician empty file templates

## Changed
- document server v6.0 and earlier is no longer supported
- Fixed opening file when maintenance mode
- Added Versioning Support (HumHub v1.10+) 

## 2.3.0
## Added
- support docxf and oform formats
- create blank docxf from creation menu
- "save as" in editor

## 2.2.2
## Fixed
- Fixed JWT

## 2.2.1
## Fixed
- Fixed French and Italian translations

## 2.2.0
## Added
- advanced server settings for specifying internal addresses
- Empty file templates added in multiple new languages
- access for groups to the application

## 2.1.4
## Fixed
- Missing `<?php` tag

## 2.1.3
## Fixed
- HumHub 1.6 compatibility (#17, #19)

## 2.1.2
## Fixed
- Fixed an issue that prevented plugin from removing (#14)


## 2.1.1
## Changed
- Improved migration failures (#12)

## Fixed
- Fixed module id (#12)


## 2.1.0
## Added
- Build script to split readme to according sections (#6)

## Changed
- Logo and screenshots for marketplace
- Updated empty files (v15)

## Fixed
- Fixed marketplace id
- Fixed HumHub minimum version (#5)


## 2.0.0
## Added
- JWT support
- Option to convert `.doc .odt .xls. ods .ppt .odp .txt .csv` files to Office Open XML
- `de`, `fi`, `fr`, `hr`, `hu`, `it`, `ja`, `nl`, `pl`, `pt_br`, `vi` translations

## Changed
- Editors will now use portal language if user language is null
- `author` and `created` fields are now passed correctly
- `firstname` and `lastname` fields are deprecated, using `name` instead
- Allow editing only for Office Open XML formats
- Issue with `/` at the end of Document Service url
- Better way to pass editors config
- Files properly marked as updated now
