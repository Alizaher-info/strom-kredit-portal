package mockapi


// LoanOffer represents a mock loan offer
type LoanOffer struct {
    Bank       string
    Interest   float64
    MaxAmount  float64
    TermMonths int
}
// GetMockLoans returns fake loan offers

var Offers = []LoanOffer{
    {"DekaBank", 3.2, 50000, 60},
    {"Sparkasse", 2.8, 40000, 48},
    {"Volksbank", 3.5, 60000, 72},
}



