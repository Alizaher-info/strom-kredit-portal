package middleware

import (
	"database/sql"
	"strings"

	"github.com/gin-gonic/gin"
	"github.com/golang-jwt/jwt/v5"
	"stromrechner-go/database" // Import the database package to access GetSecretByEmail
)

func JWTMiddleware(db *sql.DB) gin.HandlerFunc {
	return func(c *gin.Context) {
		authHeader := c.GetHeader("Authorization")
		parts := strings.Split(authHeader, " ")
		// Check if the Authorization header is in the correct format
		if len(parts) != 2 || parts[0] != "Bearer" {
			c.AbortWithStatusJSON(401, gin.H{"error": "Invalid Authorization header"})
			return
		}
		// Extract the token from the header
		tokenStr := parts[1]
		token, _, err := new(jwt.Parser).ParseUnverified(tokenStr, jwt.MapClaims{})
		if err != nil {
			c.AbortWithStatusJSON(401, gin.H{"error": "Invalid token"})
			return
		}
		// Check if the token is of type jwt.MapClaims
		claims := token.Claims.(jwt.MapClaims)
		// Check if the email claim exists and is a string
		emailClaim, ok := claims["email"].(string)
		if !ok || emailClaim == "" {
			c.AbortWithStatusJSON(401, gin.H{"error": "Missing or invalid email in token"})
			return
		}
		// Get the user's secret from the database
		secret, err := database.GetSecretByEmail(db, emailClaim)
		if err != nil {
			c.AbortWithStatusJSON(401, gin.H{"error": "Could not find secret for user"})
			return
		}

		// Parse and validate the JWT token using the user's secret
		// This will also check the signature and expiration
		validToken, err := jwt.Parse(tokenStr, func(t *jwt.Token) (interface{}, error) {
			return []byte(secret), nil
		})
		if err != nil || !validToken.Valid {
			c.AbortWithStatusJSON(401, gin.H{"error": "Invalid or expired token"})
			return
		}
		// If we reach here, the token is valid
		c.Set("user", claims)
		c.Next()
	}
}

// JWTMiddleware checks the JWT token in the Authorization header and validates it against the user's secret from the database.
