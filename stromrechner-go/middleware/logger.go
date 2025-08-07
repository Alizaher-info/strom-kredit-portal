package middleware

import (
	"log"
	"os"
	"time"

	"github.com/gin-gonic/gin"
)

func MyLoggerGinMiddleware() gin.HandlerFunc {
	// Ensure logs/ folder exists
	err := os.MkdirAll("logs", os.ModePerm)
	if err != nil {
		log.Println("⚠️ Could not create log folder:", err)
		// fallback to default logger
		return func(c *gin.Context) {
			c.Next()
		}
	}

	// Open or create the log file
	file, err := os.OpenFile("logs/server.log", os.O_APPEND|os.O_CREATE|os.O_WRONLY, 0666)
	if err != nil {
		log.Println("⚠️ Could not open log file:", err)
		return func(c *gin.Context) {
			c.Next()
		}
	}

	logger := log.New(file, "", log.LstdFlags)

	// Return the actual middleware handler
	return func(c *gin.Context) {
		start := time.Now()

		// Call the next handler
		c.Next()

		duration := time.Since(start)

		logger.Printf("[%s] %s %s %s (%s)",
			start.Format(time.RFC3339),
			c.ClientIP(),
			c.Request.Method,
			c.Request.URL.Path,
			duration,
		)
	}
}
// MyLoggerGinMiddleware logs requests to a file in the logs/ directory with timestamps and durations.