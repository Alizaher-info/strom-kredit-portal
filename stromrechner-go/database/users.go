package database

import (
	"database/sql"
)

func GetSecretByEmail(db *sql.DB, email string) (string, error) {
	var secret string
	err := db.QueryRow("SELECT jwt_secret FROM users WHERE email = ?", email).Scan(&secret)
	return secret, err
}
