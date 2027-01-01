```sql
CREATE TABLE users(
	id INT PRIMARY KEY IDENTITY(1,1),
	name VARCHAR(255),
	phoneNumber VARCHAR(10),
	otp VARCHAR(6),
	otpExpiresAt datetime,
	canManageTransaction BIT DEFAULT 0,
	canManageClients BIT DEFAULT 0,
	createdAt DATETIME DEFAULT GETDATE(),
	lastUpdatedAt DATETIME DEFAULT GETDATE()
);

CREATE TRIGGER dbo.trg_users_SetLastUpdatedAt
ON users
AFTER UPDATE
AS
BEGIN
	SET NOCOUNT ON;
    -- Avoid infinite recursion if the trigger itself fires another UPDATE
    IF TRIGGER_NESTLEVEL() > 1 RETURN;
    UPDATE t
    SET lastUpdatedAt = GETDATE()
    FROM users AS t
    INNER JOIN inserted AS i
        ON t.id = i.id;
END;

CREATE TABLE clients(
	id INT PRIMARY KEY IDENTITY(1,1),
	name VARCHAR(255),
	phoneNumber varchar(10),
	canReceiveAnonymous BIT DEFAULT 0,
	pan VARCHAR(10),
	gst VARCHAR(15),
	aadhar VARCHAR(12),
	address VARCHAR(255),
	city VARCHAR(255),
	state VARCHAR(255),
	balance DECIMAL(16, 2),
	createdBy int not null,
	createdAt DATETIME DEFAULT GETDATE(),
	lastUpdatedAt DATETIME DEFAULT GETDATE()
);

CREATE TRIGGER dbo.trg_clients_SetLastUpdatedAt
ON clients
AFTER UPDATE
AS
BEGIN
	SET NOCOUNT ON;
    -- Avoid infinite recursion if the trigger itself fires another UPDATE
    IF TRIGGER_NESTLEVEL() > 1 RETURN;
    UPDATE t
    SET lastUpdatedAt = getdate()
    FROM clients AS t
    INNER JOIN inserted AS i
        ON t.id = i.id;
END;

create TABLE transactions(
	id INT PRIMARY KEY IDENTITY(1,1),
	payerId INT,
	payeeId INT not null,
	grossAmount DECIMAL(16, 2),
	deductionPercentage DECIMAL(5, 2),
	deductionAmount DECIMAL(16, 2) NULL,
    netPayable DECIMAL(16, 2) NULL,
	createdBy int not null,
	createdAt DATETIME DEFAULT GETDATE(),
	lastUpdatedAt DATETIME DEFAULT GETDATE()
);

CREATE TRIGGER dbo.trg_transactions_SetLastUpdatedAt
ON transactions
AFTER UPDATE
AS
BEGIN
	SET NOCOUNT ON;
    -- Avoid infinite recursion if the trigger itself fires another UPDATE
    IF TRIGGER_NESTLEVEL() > 1 RETURN;
    UPDATE t
    SET lastUpdatedAt = GETDATE()
    FROM transactions AS t
    INNER JOIN inserted AS i
        ON t.id = i.id;
END;
```