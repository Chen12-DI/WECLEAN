using Microsoft.AspNetCore.Builder;
using Microsoft.Extensions.DependencyInjection;
using Microsoft.Extensions.Hosting;

var builder = WebApplication.CreateBuilder(args);

// 1. Tambahkan Controller
builder.Services.AddControllers();

// 2. IZINKAN PHP MENGHUBUNGI C# (CORS)
builder.Services.AddCors(options =>
{
    options.AddPolicy("AllowAll",
        policy =>
        {
            policy.AllowAnyOrigin()
                  .AllowAnyMethod()
                  .AllowAnyHeader();
        });
});

var app = builder.Build();

// 3. Gunakan CORS
app.UseCors("AllowAll");

app.UseAuthorization();

// --- PENTING: JANGAN PAKAI app.UseHttpsRedirection(); ---
// app.UseHttpsRedirection();  <-- Baris ini yang bikin error, kita hapus/komentar saja.

app.MapControllers();

// 4. JALANKAN DI PORT 5209 (HTTP)
app.Run("http://localhost:5209");