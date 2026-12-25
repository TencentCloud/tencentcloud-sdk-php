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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeCVMSemiPrecheck请求参数结构体
 *
 * @method array getCVMInstanceIds() 获取需要检查的CVM节点ID
 * @method void setCVMInstanceIds(array $CVMInstanceIds) 设置需要检查的CVM节点ID
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method string getResourceGroupId() 获取资源组ID
 * @method void setResourceGroupId(string $ResourceGroupId) 设置资源组ID
 * @method string getChargeType() 获取计费类型，当前无用
 * @method void setChargeType(string $ChargeType) 设置计费类型，当前无用
 */
class DescribeCVMSemiPrecheckRequest extends AbstractModel
{
    /**
     * @var array 需要检查的CVM节点ID
     */
    public $CVMInstanceIds;

    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var string 资源组ID
     */
    public $ResourceGroupId;

    /**
     * @var string 计费类型，当前无用
     */
    public $ChargeType;

    /**
     * @param array $CVMInstanceIds 需要检查的CVM节点ID
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param string $ResourceGroupId 资源组ID
     * @param string $ChargeType 计费类型，当前无用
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
        if (array_key_exists("CVMInstanceIds",$param) and $param["CVMInstanceIds"] !== null) {
            $this->CVMInstanceIds = $param["CVMInstanceIds"];
        }

        if (array_key_exists("TiProjectId",$param) and $param["TiProjectId"] !== null) {
            $this->TiProjectId = $param["TiProjectId"];
        }

        if (array_key_exists("ResourceGroupId",$param) and $param["ResourceGroupId"] !== null) {
            $this->ResourceGroupId = $param["ResourceGroupId"];
        }

        if (array_key_exists("ChargeType",$param) and $param["ChargeType"] !== null) {
            $this->ChargeType = $param["ChargeType"];
        }
    }
}
