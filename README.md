# Navigation Boards (navboard)

Create navigation pages in CiviCRM made of **tiles** that link to other CiviCRM
screens (or external sites), grouped into **sections** with headings.

This is an [extension for CiviCRM](https://docs.civicrm.org/sysadmin/en/latest/customize/extensions/), licensed under [AGPL-3.0](LICENSE.txt).

## Getting started

Go to **Administer › Customize Data and Screens › Navigation Boards**
(`civicrm/admin/navboard`). An example board, **Quick Links**, is created on
install at `civicrm/navboard/quick-links`.

### Boards

Each board has:

- **Title** and optional **introduction** text.
- **URL name**: the board is at `civicrm/navboard/<name>`. Generated from the title if left blank.
- **Required permission** (optional), on top of "access CiviCRM".
- **Show in menu under** (optional): adds the board to the navigation menu under any existing item, with an optional icon and order.
- **Enabled**: disabled boards are visible only to administrators.

Boards can be copied, including all their sections and tiles.

### Sections and tiles

Open **Edit layout** for a board to:

- add, edit and delete **sections** (heading, description, icon);
- add, edit and delete **tiles** (title, link, description, icon, accent colour, permission, open in new tab);
- **drag** sections to reorder them, and drag tiles to reorder them or move them between sections.

A tile's **link** can be:

- a CiviCRM path, e.g. `civicrm/contact/add?reset=1&ct=Individual` or `civicrm/admin/search#/list`;
- a full address copied from the browser on this site (stored as a path, so it survives a change of domain);
- an external `https://` address.

### Who sees what

- Tiles linking to CiviCRM pages are **hidden automatically** from users who cannot open that page.
- A tile or board can also require a specific permission.
- Sections with no visible tiles are not shown.

## Technical notes

- Data is stored in `civicrm_navboard_page`, `civicrm_navboard_section` and
  `civicrm_navboard_tile`, available through APIv4 as `NavboardPage`,
  `NavboardSection` and `NavboardTile`. Reading needs "access CiviCRM";
  changing needs "administer CiviCRM".
- Deleting a board deletes its sections and tiles; deleting a section deletes its tiles.
