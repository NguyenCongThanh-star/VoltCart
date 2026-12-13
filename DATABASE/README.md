# DATABASE

| File | Content |
|---|---|
| [`ERD.md`](ERD.md) | Database design: 13 tables, relationships, constraints, BCNF keys and dependencies |
| [`schema.sql`](schema.sql) | MySQL schema exported from the Laravel migrations |
| [`sample-database-data.sql`](sample-database-data.sql) | Full database with the sample data (40 products, 15 orders, 5 accounts, 1 coupon, 1 chat), exported after `php artisan migrate:fresh --seed` |

The ERD diagram is in `DOCUMENTATION/analysis/diagrams/erd/ERD-database.pdf`.

The Laravel migrations in `CODE/database/migrations` are the source of truth. The normal way to build the
database is `php artisan migrate` (see `DOCUMENTATION/SETUP.md`). `schema.sql` is for reading the design or
for creating the tables without Laravel:

```
mysql -u root voltcart < DATABASE/schema.sql
```

After changing a migration, export `schema.sql` again so the two stay the same.

To load the sample data without Laravel, into an empty database:

```
mysql -u root voltcart < DATABASE/sample-database-data.sql
```

The sample accounts and passwords are listed in `DOCUMENTATION/SETUP.md`.
