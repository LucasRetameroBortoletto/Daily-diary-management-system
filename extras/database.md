# Database structure 


```mermaid 
erDiagram

diary {
    id INT pk
    title VARCHAR(120) 
    note TEXT
    created_at TIMESTAMPTZ
    updated_at TIMESTAMPTZ 
}

users {
    id INT pk
    password VARCHAR(255)
    username VARCHAR(255)
}

```

# Database 

```sql 
CREATE TABLE diary (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    note TEXT NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    password VARCHAR(255) NOT NULL,
    username VARCHAR(255) UNIQUE NOT NULL
);

 ```