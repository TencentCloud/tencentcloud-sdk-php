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
 * 修改脱敏策略关联的 wrapper（三态语义：不传=保持/PolicyId非空=关联或更换/PolicyId空字符串=解绑）
 *
 * @method string getPolicyId() 获取目标策略 ID；非空=关联/更换，空字符串=解绑；来源：ListDataMaskPolicies 返回的 Items[].PolicyId；一个脱敏标签同一时刻只能关联 1 个脱敏策略
 * @method void setPolicyId(string $PolicyId) 设置目标策略 ID；非空=关联/更换，空字符串=解绑；来源：ListDataMaskPolicies 返回的 Items[].PolicyId；一个脱敏标签同一时刻只能关联 1 个脱敏策略
 * @method string getWorkspaceId() 获取关联调用方的工作空间 ID；关联/更换场景必填且禁止传 all；解绑场景可选
 * @method void setWorkspaceId(string $WorkspaceId) 设置关联调用方的工作空间 ID；关联/更换场景必填且禁止传 all；解绑场景可选
 */
class UpdatePolicyAttaching extends AbstractModel
{
    /**
     * @var string 目标策略 ID；非空=关联/更换，空字符串=解绑；来源：ListDataMaskPolicies 返回的 Items[].PolicyId；一个脱敏标签同一时刻只能关联 1 个脱敏策略
     */
    public $PolicyId;

    /**
     * @var string 关联调用方的工作空间 ID；关联/更换场景必填且禁止传 all；解绑场景可选
     */
    public $WorkspaceId;

    /**
     * @param string $PolicyId 目标策略 ID；非空=关联/更换，空字符串=解绑；来源：ListDataMaskPolicies 返回的 Items[].PolicyId；一个脱敏标签同一时刻只能关联 1 个脱敏策略
     * @param string $WorkspaceId 关联调用方的工作空间 ID；关联/更换场景必填且禁止传 all；解绑场景可选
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

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }
    }
}
