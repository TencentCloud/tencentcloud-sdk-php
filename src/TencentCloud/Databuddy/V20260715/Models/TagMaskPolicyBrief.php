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
 * 标签关联的脱敏策略简要信息（ListTags 返回的 Items[].MaskPolicy）
 *
 * @method string getPolicyId() 获取脱敏策略 ID（前端用于跳转脱敏策略详情页）
 * @method void setPolicyId(string $PolicyId) 设置脱敏策略 ID（前端用于跳转脱敏策略详情页）
 * @method string getPolicyName() 获取脱敏策略名称
 * @method void setPolicyName(string $PolicyName) 设置脱敏策略名称
 * @method string getBindTime() 获取关联建立时间（13位时间戳）
 * @method void setBindTime(string $BindTime) 设置关联建立时间（13位时间戳）
 */
class TagMaskPolicyBrief extends AbstractModel
{
    /**
     * @var string 脱敏策略 ID（前端用于跳转脱敏策略详情页）
     */
    public $PolicyId;

    /**
     * @var string 脱敏策略名称
     */
    public $PolicyName;

    /**
     * @var string 关联建立时间（13位时间戳）
     */
    public $BindTime;

    /**
     * @param string $PolicyId 脱敏策略 ID（前端用于跳转脱敏策略详情页）
     * @param string $PolicyName 脱敏策略名称
     * @param string $BindTime 关联建立时间（13位时间戳）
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
        if (array_key_exists("PolicyId",$param) and $param["PolicyId"] !== null) {
            $this->PolicyId = $param["PolicyId"];
        }

        if (array_key_exists("PolicyName",$param) and $param["PolicyName"] !== null) {
            $this->PolicyName = $param["PolicyName"];
        }

        if (array_key_exists("BindTime",$param) and $param["BindTime"] !== null) {
            $this->BindTime = $param["BindTime"];
        }
    }
}
