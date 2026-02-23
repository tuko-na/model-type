<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /**
     * ユーザーが製品を閲覧できるか判定
     */
    public function view(User $user, Product $product): bool
    {
        return $this->belongsToUserGroup($user, $product);
    }

    /**
     * ユーザーが製品を更新できるか判定
     */
    public function update(User $user, Product $product): bool
    {
        return $this->belongsToUserGroup($user, $product);
    }

    /**
     * ユーザーが製品を削除できるか判定
     */
    public function delete(User $user, Product $product): bool
    {
        return $this->belongsToUserGroup($user, $product);
    }

    /**
     * 製品がユーザーの所属グループに属しているか判定
     */
    private function belongsToUserGroup(User $user, Product $product): bool
    {
        return $user->groups()->where('groups.id', $product->group_id)->exists();
    }
}
