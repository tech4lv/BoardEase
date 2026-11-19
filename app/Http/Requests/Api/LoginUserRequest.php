<?php
namespace App\Http\Requests\Api;
use Illuminate\Foundation\Http\FormRequest;
/**
* Validates the data sent to POST /api/v1/auth/login.
*/
class LoginUserRequest extends FormRequest
{
 public function authorize(): bool
 {
 return true;
 }
 public function rules(): array
 {
 return [
 'email' => ['required', 'email'],
 'password' => ['required', 'string'],
 ];
 }
 /**
 * Descriptions and examples shown in the Scribe documentation.
 */
 public function bodyParameters(): array
 {
 return [
 'email' => [
 'description' => 'The account email.',
 'example' => 'admin@boardease.com',
 ],
 'password' => [
 'description' => 'The account password.',
 'example' => 'password',
 ],
 ];
 }
}