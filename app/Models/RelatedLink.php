<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Links in the website footer, managed in Admin → Related Links. */
class RelatedLink extends Model
{
    protected $fillable = ['title', 'url', 'sort_order', 'status'];

    /** Another website, so it opens in a new tab. */
    public function isExternal(): bool
    {
        return (bool) preg_match('~^https?://~i', $this->url);
    }

    /** A web address, or a page of this website such as /projects. */
    public function isSafe(): bool
    {
        return (bool) preg_match('~^(https?://|/(?!/))~i', $this->url);
    }
}
