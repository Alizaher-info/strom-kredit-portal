package handlers

import (
	"net/http"

	"github.com/gin-gonic/gin"
)

// Input defines the input structure for electricity cost calculation
type Input struct {
	Consumption float64 `json:"consumption" example:"3500"`
	Price       float64 `json:"price" example:"0.29"`
}

// Response defines the output structure for electricity cost calculation
type Response struct {
	Consumption float64 `json:"consumption" example:"3500"`
	PricePerKWh float64 `json:"price_per_kwh" example:"0.29"`
	TotalCost   float64 `json:"total_cost" example:"1015"`
}

// ErrorResponse is used for error messages
type ErrorResponse struct {
	Error string `json:"error" example:"Invalid input"`
}

// ElectricityHandler calculates electricity cost
// @Summary Calculate electricity cost
// @Description Returns total cost based on consumption and price
// @Tags Electricity
// @Accept json
// @Produce json
// @Security BearerAuth
// @Param data body Input true "Electricity input"
// @Success 200 {object} Response
// @Failure 400 {object} ErrorResponse
// @Failure 401 {object} ErrorResponse
// @Router /secure/electricity [post]
func ElectricityHandler(c *gin.Context) {
	var input Input

	if err := c.ShouldBindJSON(&input); err != nil {
		c.JSON(http.StatusBadRequest, ErrorResponse{Error: "Invalid input"})
		return
	}

	if input.Consumption <= 0 || input.Price <= 0 {
		c.JSON(http.StatusBadRequest, ErrorResponse{Error: "Consumption and price must be greater than 0"})
		return
	}

	resp := Response{
		Consumption: input.Consumption,
		PricePerKWh: input.Price,
		TotalCost:   input.Consumption * input.Price,
	}

	c.JSON(http.StatusOK, resp)
}
