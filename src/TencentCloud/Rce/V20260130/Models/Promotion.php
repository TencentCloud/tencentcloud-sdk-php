<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Rce\V20260130\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 营销活动
 *
 * @method string getPromotionId() 获取<p>营销活动ID</p>
 * @method void setPromotionId(string $PromotionId) 设置<p>营销活动ID</p>
 * @method string getPromotionName() 获取<p>营销活动名称</p>
 * @method void setPromotionName(string $PromotionName) 设置<p>营销活动名称</p>
 * @method string getDescription() 获取<p>营销活动描述</p>
 * @method void setDescription(string $Description) 设置<p>营销活动描述</p>
 * @method string getInviterUserId() 获取<p>邀请人ID。客户系统中的用户ID。</p>
 * @method void setInviterUserId(string $InviterUserId) 设置<p>邀请人ID。客户系统中的用户ID。</p>
 * @method Coupon getCoupon() 获取<p>优惠券</p>
 * @method void setCoupon(Coupon $Coupon) 设置<p>优惠券</p>
 * @method CreditPoint getCreditPoint() 获取<p>积分</p>
 * @method void setCreditPoint(CreditPoint $CreditPoint) 设置<p>积分</p>
 */
class Promotion extends AbstractModel
{
    /**
     * @var string <p>营销活动ID</p>
     */
    public $PromotionId;

    /**
     * @var string <p>营销活动名称</p>
     */
    public $PromotionName;

    /**
     * @var string <p>营销活动描述</p>
     */
    public $Description;

    /**
     * @var string <p>邀请人ID。客户系统中的用户ID。</p>
     */
    public $InviterUserId;

    /**
     * @var Coupon <p>优惠券</p>
     */
    public $Coupon;

    /**
     * @var CreditPoint <p>积分</p>
     */
    public $CreditPoint;

    /**
     * @param string $PromotionId <p>营销活动ID</p>
     * @param string $PromotionName <p>营销活动名称</p>
     * @param string $Description <p>营销活动描述</p>
     * @param string $InviterUserId <p>邀请人ID。客户系统中的用户ID。</p>
     * @param Coupon $Coupon <p>优惠券</p>
     * @param CreditPoint $CreditPoint <p>积分</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("PromotionId",$param) and $param["PromotionId"] !== null) {
            $this->PromotionId = $param["PromotionId"];
        }

        if (array_key_exists("PromotionName",$param) and $param["PromotionName"] !== null) {
            $this->PromotionName = $param["PromotionName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("InviterUserId",$param) and $param["InviterUserId"] !== null) {
            $this->InviterUserId = $param["InviterUserId"];
        }

        if (array_key_exists("Coupon",$param) and $param["Coupon"] !== null) {
            $this->Coupon = new Coupon();
            $this->Coupon->deserialize($param["Coupon"]);
        }

        if (array_key_exists("CreditPoint",$param) and $param["CreditPoint"] !== null) {
            $this->CreditPoint = new CreditPoint();
            $this->CreditPoint->deserialize($param["CreditPoint"]);
        }
    }
}
