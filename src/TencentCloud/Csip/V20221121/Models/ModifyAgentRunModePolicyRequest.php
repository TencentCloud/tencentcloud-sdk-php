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
 * ModifyAgentRunModePolicy请求参数结构体
 *
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 * @method CsipRunModeCustomPolicyInput getCustomPolicy() 获取<p>自定义运行参数；省略不更新</p>
 * @method void setCustomPolicy(CsipRunModeCustomPolicyInput $CustomPolicy) 设置<p>自定义运行参数；省略不更新</p>
 * @method array getAddAdvanceModeInstanceIDs() 获取<p>添加到安全优先的机器 实例 ID</p>
 * @method void setAddAdvanceModeInstanceIDs(array $AddAdvanceModeInstanceIDs) 设置<p>添加到安全优先的机器 实例 ID</p>
 * @method array getDelAdvanceModeInstanceIDs() 获取<p>从安全优先移除的机器 实例 ID</p>
 * @method void setDelAdvanceModeInstanceIDs(array $DelAdvanceModeInstanceIDs) 设置<p>从安全优先移除的机器 实例 ID</p>
 * @method array getAddCustomModeInstanceIDs() 获取<p>添加到自定义的机器 实例 ID</p>
 * @method void setAddCustomModeInstanceIDs(array $AddCustomModeInstanceIDs) 设置<p>添加到自定义的机器 实例 ID</p>
 * @method array getDelCustomModeInstanceIDs() 获取<p>从自定义移除的机器 实例 ID</p>
 * @method void setDelCustomModeInstanceIDs(array $DelCustomModeInstanceIDs) 设置<p>从自定义移除的机器 实例 ID</p>
 */
class ModifyAgentRunModePolicyRequest extends AbstractModel
{
    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @var CsipRunModeCustomPolicyInput <p>自定义运行参数；省略不更新</p>
     */
    public $CustomPolicy;

    /**
     * @var array <p>添加到安全优先的机器 实例 ID</p>
     */
    public $AddAdvanceModeInstanceIDs;

    /**
     * @var array <p>从安全优先移除的机器 实例 ID</p>
     */
    public $DelAdvanceModeInstanceIDs;

    /**
     * @var array <p>添加到自定义的机器 实例 ID</p>
     */
    public $AddCustomModeInstanceIDs;

    /**
     * @var array <p>从自定义移除的机器 实例 ID</p>
     */
    public $DelCustomModeInstanceIDs;

    /**
     * @param array $MemberId <p>集团账号的成员id</p>
     * @param CsipRunModeCustomPolicyInput $CustomPolicy <p>自定义运行参数；省略不更新</p>
     * @param array $AddAdvanceModeInstanceIDs <p>添加到安全优先的机器 实例 ID</p>
     * @param array $DelAdvanceModeInstanceIDs <p>从安全优先移除的机器 实例 ID</p>
     * @param array $AddCustomModeInstanceIDs <p>添加到自定义的机器 实例 ID</p>
     * @param array $DelCustomModeInstanceIDs <p>从自定义移除的机器 实例 ID</p>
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
        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("CustomPolicy",$param) and $param["CustomPolicy"] !== null) {
            $this->CustomPolicy = new CsipRunModeCustomPolicyInput();
            $this->CustomPolicy->deserialize($param["CustomPolicy"]);
        }

        if (array_key_exists("AddAdvanceModeInstanceIDs",$param) and $param["AddAdvanceModeInstanceIDs"] !== null) {
            $this->AddAdvanceModeInstanceIDs = $param["AddAdvanceModeInstanceIDs"];
        }

        if (array_key_exists("DelAdvanceModeInstanceIDs",$param) and $param["DelAdvanceModeInstanceIDs"] !== null) {
            $this->DelAdvanceModeInstanceIDs = $param["DelAdvanceModeInstanceIDs"];
        }

        if (array_key_exists("AddCustomModeInstanceIDs",$param) and $param["AddCustomModeInstanceIDs"] !== null) {
            $this->AddCustomModeInstanceIDs = $param["AddCustomModeInstanceIDs"];
        }

        if (array_key_exists("DelCustomModeInstanceIDs",$param) and $param["DelCustomModeInstanceIDs"] !== null) {
            $this->DelCustomModeInstanceIDs = $param["DelCustomModeInstanceIDs"];
        }
    }
}
