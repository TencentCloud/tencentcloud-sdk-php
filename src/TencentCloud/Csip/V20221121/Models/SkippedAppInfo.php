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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 被剔除的账号及剔除原因
 *
 * @method integer getAppID() 获取账号 AppID。
 * @method void setAppID(integer $AppID) 设置账号 AppID。
 * @method string getReason() 获取剔除原因
枚举值：
SELF：共享账号包含操作者自身
NOT_MANAGED：该账号不在当前订单账号的可管理范围内
SELF_BOUGHT：该账号已自行购买本模块配额
SHARED_BY_OTHER：该账号已被其他账号共享本模块配额
 * @method void setReason(string $Reason) 设置剔除原因
枚举值：
SELF：共享账号包含操作者自身
NOT_MANAGED：该账号不在当前订单账号的可管理范围内
SELF_BOUGHT：该账号已自行购买本模块配额
SHARED_BY_OTHER：该账号已被其他账号共享本模块配额
 */
class SkippedAppInfo extends AbstractModel
{
    /**
     * @var integer 账号 AppID。
     */
    public $AppID;

    /**
     * @var string 剔除原因
枚举值：
SELF：共享账号包含操作者自身
NOT_MANAGED：该账号不在当前订单账号的可管理范围内
SELF_BOUGHT：该账号已自行购买本模块配额
SHARED_BY_OTHER：该账号已被其他账号共享本模块配额
     */
    public $Reason;

    /**
     * @param integer $AppID 账号 AppID。
     * @param string $Reason 剔除原因
枚举值：
SELF：共享账号包含操作者自身
NOT_MANAGED：该账号不在当前订单账号的可管理范围内
SELF_BOUGHT：该账号已自行购买本模块配额
SHARED_BY_OTHER：该账号已被其他账号共享本模块配额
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
        if (array_key_exists("AppID",$param) and $param["AppID"] !== null) {
            $this->AppID = $param["AppID"];
        }

        if (array_key_exists("Reason",$param) and $param["Reason"] !== null) {
            $this->Reason = $param["Reason"];
        }
    }
}
