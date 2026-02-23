<?php

namespace App\Policies;

use App\Models\Incident;
use App\Models\Product;
use App\Models\User;

class IncidentPolicy
{
    /**
     * ユーザーがインシデントを閲覧できるか判定
     */
    public function view(User $user, Incident $incident): bool
    {
        return $this->belongsToUserGroup($user, $incident);
    }

    /**
     * ユーザーがインシデントを作成できるか判定（Product経由のネストルート用）
     */
    public function create(User $user, Product $product): bool
    {
        return $user->groups()->where('groups.id', $product->group_id)->exists();
    }

    /**
     * ユーザーがインシデントを更新できるか判定
     */
    public function update(User $user, Incident $incident): bool
    {
        return $this->belongsToUserGroup($user, $incident);
    }

    /**
     * ユーザーがインシデントを削除できるか判定
     */
    public function delete(User $user, Incident $incident): bool
    {
        return $this->belongsToUserGroup($user, $incident);
    }

    /**
     * インシデントがユーザーの所属グループに属しているか判定
     */
    private function belongsToUserGroup(User $user, Incident $incident): bool
    {
        return $user->groups()->where('groups.id', $incident->group_id)->exists();
    }
}
