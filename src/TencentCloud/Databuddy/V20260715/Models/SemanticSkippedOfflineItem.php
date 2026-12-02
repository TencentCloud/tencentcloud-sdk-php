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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Force级联下线时因无权限等原因被跳过下线的对象明细（design §3.6）
 *
 * @method string getItemType() 获取<p>对象类型：METRIC / MODEL / DIMENSION / ENTITY</p>
 * @method void setItemType(string $ItemType) 设置<p>对象类型：METRIC / MODEL / DIMENSION / ENTITY</p>
 * @method integer getItemId() 获取<p>对象ID</p>
 * @method void setItemId(integer $ItemId) 设置<p>对象ID</p>
 * @method string getItemName() 获取<p>对象名称（label优先，name兜底），用于前端展示</p>
 * @method void setItemName(string $ItemName) 设置<p>对象名称（label优先，name兜底），用于前端展示</p>
 * @method string getReason() 获取<p>跳过原因（如「当前用户没有该指标的Manage权限，已跳过下线」），面向前端提示的可读文案</p>
 * @method void setReason(string $Reason) 设置<p>跳过原因（如「当前用户没有该指标的Manage权限，已跳过下线」），面向前端提示的可读文案</p>
 */
class SemanticSkippedOfflineItem extends AbstractModel
{
    /**
     * @var string <p>对象类型：METRIC / MODEL / DIMENSION / ENTITY</p>
     */
    public $ItemType;

    /**
     * @var integer <p>对象ID</p>
     */
    public $ItemId;

    /**
     * @var string <p>对象名称（label优先，name兜底），用于前端展示</p>
     */
    public $ItemName;

    /**
     * @var string <p>跳过原因（如「当前用户没有该指标的Manage权限，已跳过下线」），面向前端提示的可读文案</p>
     */
    public $Reason;

    /**
     * @param string $ItemType <p>对象类型：METRIC / MODEL / DIMENSION / ENTITY</p>
     * @param integer $ItemId <p>对象ID</p>
     * @param string $ItemName <p>对象名称（label优先，name兜底），用于前端展示</p>
     * @param string $Reason <p>跳过原因（如「当前用户没有该指标的Manage权限，已跳过下线」），面向前端提示的可读文案</p>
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
        if (array_key_exists("ItemType",$param) and $param["ItemType"] !== null) {
            $this->ItemType = $param["ItemType"];
        }

        if (array_key_exists("ItemId",$param) and $param["ItemId"] !== null) {
            $this->ItemId = $param["ItemId"];
        }

        if (array_key_exists("ItemName",$param) and $param["ItemName"] !== null) {
            $this->ItemName = $param["ItemName"];
        }

        if (array_key_exists("Reason",$param) and $param["Reason"] !== null) {
            $this->Reason = $param["Reason"];
        }
    }
}
