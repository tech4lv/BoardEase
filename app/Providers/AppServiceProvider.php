<?php
namespace App\Providers;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use App\Policies\V1\BookingPolicy;
use App\Policies\V1\PaymentPolicy;
use App\Policies\V1\RoomPolicy;
use App\Policies\V1\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider
{
 /**
 * Register any application services.
 */
 public function register(): void
 {
 //
 }
 /**
 * Bootstrap any application services.
 */
 public function boot(): void
 {
 // Booking models are protected by BookingPolicy
 Gate::policy(Booking::class, BookingPolicy::class);
 // User models are protected by UserPolicy
 Gate::policy(User::class, UserPolicy::class);
 // Room models are protected by RoomPolicy
 Gate::policy(Room::class, RoomPolicy::class);
 // Payment models are protected by PaymentPolicy
 Gate::policy(Payment::class, PaymentPolicy::class);
 }
}