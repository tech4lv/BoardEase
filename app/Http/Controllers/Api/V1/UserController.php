<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Filters\V1\TenantFilter;
use App\Http\Requests\Api\V1\ReplaceUserRequest;
use App\Http\Requests\Api\V1\StoreUserRequest;
use App\Http\Requests\Api\V1\UpdateUserRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
/**
* @group Users
*
* User management (admin only): create, list, replace, update and delete admin and client
accounts.
*/
class UserController extends APIController
{
 /**
 * List users
 *
 * GET /api/v1/users
 * Lists every user (admins and clients), with the filters and sorting from the URL.
 *
 * @queryParam name string Filter by name. Use * as a wildcard. Example: *Admin*
 * @queryParam sort string Sort by name, email or createdAt. Example: -createdAt
 */
 public function index(TenantFilter $filters)
 {
 if (! $this->isAble('view', new User())) {
 return $this->notAuthorized('You are not authorized to view those resources.');
 }
 return UserResource::collection(
 User::filter($filters)->paginate()
 );
 }
 /**
 * POST /api/v1/users
 * Creates a user (needs the user:create ability).
 */
 public function store(StoreUserRequest $request)
 {
 if ($this->isAble('store', User::class)) {
 return new UserResource(User::create($request->mappedAttributes()));
 }
 return $this->notAuthorized('You are not authorized to create that resource.');
 }
 /**
 * GET /api/v1/users/{user}
 * Shows one user. ?include=bookings also loads the user's bookings.
 */
 public function show(User $user)
 {
 if (! $this->isAble('view', $user)) {
 return $this->notAuthorized('You are not authorized to view that resource.');
 }
 if ($this->include('bookings')) {
 return new UserResource($user->load('bookings'));
 }
 return new UserResource($user);
 }
 /**
 * PATCH /api/v1/users/{user}
 * Updates only the fields that were sent (needs user:update).
 */
 public function update(UpdateUserRequest $request, User $user)
 {
 if ($this->isAble('update', $user)) {
 $user->update($request->mappedAttributes());
 return new UserResource($user);
 }
 return $this->notAuthorized('You are not authorized to update that resource.');
 }
 /**
 * PUT /api/v1/users/{user}
 * Replaces the whole user: every field is required (needs user:replace).
 */
 public function replace(ReplaceUserRequest $request, User $user)
 {
 if ($this->isAble('replace', $user)) {
 $user->update($request->mappedAttributes());
 return new UserResource($user);
 }
 return $this->notAuthorized('You are not authorized to replace that resource.');
 }
 /**
 * DELETE /api/v1/users/{user}
 * Deletes the user and, through the foreign key, their bookings (needs user:delete).
 */
 public function destroy(User $user)
 {
 if ($this->isAble('delete', $user)) {
 $user->delete();
 return $this->ok('User successfully deleted');
 }
 return $this->notAuthorized('You are not authorized to delete that resource.');
 }
}