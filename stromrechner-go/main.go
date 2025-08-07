package main

import (
	"database/sql"
	 "log"
	"github.com/gin-gonic/gin"
	_ "github.com/go-sql-driver/mysql"
	"stromrechner-go/handlers"
	"stromrechner-go/middleware"
	
	swaggerFiles "github.com/swaggo/files"
	ginSwagger "github.com/swaggo/gin-swagger"
	_ "stromrechner-go/docs" 
)
// @title Stromrechner API
// @version 1.0
// @description Diese API berechnet Stromkosten für registrierte Benutzer.
// @securityDefinitions.apikey BearerAuth
// @in header
// @name Authorization
// @host localhost:8080
// @BasePath /

// @securityDefinitions.apikey BearerAuth
// @in header
// @name Authorization

// Initialize the database connection
var db *sql.DB
func main() {
		var err error
	db, err = sql.Open("mysql", "root:@tcp(127.0.0.1:3307)/finanzcms")
	if err != nil {
		log.Fatal("❌ DB-Verbindung fehlgeschlagen:", err)
	}
	defer db.Close()
    
	router := gin.Default()
	
	// Swagger documentation route
	router.GET("/swagger/*any", ginSwagger.WrapHandler(swaggerFiles.Handler))
	// Middleware setup
    router.Use(middleware.JWTMiddleware(db))

	router.Use(middleware.MyLoggerGinMiddleware())
	
	// Protected routes
	protected := router.Group("/secure")
	protected.POST("/electricity", handlers.ElectricityHandler)
	protected.POST("/loan", handlers.LoadHandlers)
	
	//  Public route for testing
	router.GET("/status", func(c *gin.Context) {
		c.JSON(200, gin.H{"message": "API is online"})
	})

	router.Run(":8080")
}
