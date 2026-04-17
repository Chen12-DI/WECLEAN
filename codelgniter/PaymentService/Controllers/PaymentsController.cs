using Microsoft.AspNetCore.Mvc;
using PaymentService.Models;
using System;
using System.Threading.Tasks;

namespace PaymentService.Controllers
{
    [Route("api/[controller]")] 
    [ApiController]
    public class PaymentsController : ControllerBase
    {
        // Endpoint: POST /api/Payments
        [HttpPost]
        public async Task<IActionResult> PostPayment([FromBody] PaymentRequest request)
        {
            // 1. Validasi Data
            if (request.Amount <= 0)
            {
                return BadRequest(new { message = "Jumlah pembayaran harus lebih besar dari nol." });
            }

         
            await Task.Delay(500); 

            // Simulasi ID transaksi unik
            int generatedTransactionId = new Random().Next(10000, 99999);
            
           
            return StatusCode(201, new 
            { 
                message = "Pembayaran berhasil diproses.",
                transaction_id = generatedTransactionId,
                status = "COMPLETED",
                received_amount = request.Amount 
            });
        }
    }
}