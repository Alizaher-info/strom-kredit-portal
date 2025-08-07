package handlers

import (
	"net/http"
	"stromrechner-go/mockapi"
	"github.com/gin-gonic/gin"
	"fmt"
)


// LoanResponse represents the response structure for loan offers
type LoanRequest struct {
	Bank        string  `json:"bank"`
	Amount 	float64 `json:"amount"`
	Months float64 `json:"months"`
}

type LoanResponse struct {
	Bank        string  `json:"bank"`
	Interest    float64 `json:"interest"`
	Duration    int     `json:"duration_months"`
	MonthlyRate float64 `json:"monthly_rate"`
	TotalCost   float64 `json:"total_cost"`
}

// GetLoanOffers returns mock loan offers
func LoadHandlers(c *gin.Context) {
	var request LoanRequest
	if err := c.ShouldBindJSON(&request); err != nil {
		c.JSON(http.StatusBadRequest, gin.H{"error": "Invalid input"})
		return
	}
	    fmt.Printf("Anfrage erhalten: %+v\n", request)
	var matchedOffer *mockapi.LoanOffer
	for _, offer := range mockapi.Offers {
		if offer.Bank == request.Bank {
			matchedOffer = &offer
			break
		}
	}
	if matchedOffer == nil {
		c.JSON(http.StatusNotFound, gin.H{"error": "No matching loan offers found"})
		return
	}
	monthlyRate := (request.Amount * (1 + matchedOffer.Interest/100)) / float64(request.Months)
	
	totalCost := monthlyRate * float64(request.Months)
	response := LoanResponse{
		Bank:        matchedOffer.Bank,
		Interest:    matchedOffer.Interest,
		Duration:    int(request.Months),
		MonthlyRate: monthlyRate,
		TotalCost:   totalCost,

	}
	c.JSON(http.StatusOK, response)

}


