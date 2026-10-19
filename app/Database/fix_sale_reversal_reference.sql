-- Required only where the reserve log still uses integer sale references.
ALTER TABLE payment_default_units MODIFY sale_id VARCHAR(15) NOT NULL;
