# DATABASE

| File | Content |
|---|---|
| [`ERD.md`](ERD.md) | Database design: 11 tables, relationships, constraints, BCNF keys and dependencies |
| [`schema.sql`](schema.sql) | MySQL schema exported from the Laravel migrations |
| `sample-database-data.sql` | Sample data for testing and the demo (to be added) |

The ERD diagram is in `DOCUMENTATION/analysis/diagrams/erd/ERD-database.pdf`.

The Laravel migrations in `CODE/database/migrations` are the source of truth. The normal way to build the
database is `php artisan migrate` (see `DOCUMENTATION/SETUP.md`). `schema.sql` is for reading the design or
for creating the tables without Laravel:

```
mysql -u root voltcart < DATABASE/schema.sql
```

After changing a migration, export `schema.sql` again so the two stay the same.
