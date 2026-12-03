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
 * 模型对比中的模型身份；供应商、模型名称、版本、卡型四个字段按原值共同确定一个模型
 *
 * @method string getSupplierName() 获取供应商名称，取基线中保存的快照，不读取配置管理中的模型当前值
 * @method void setSupplierName(string $SupplierName) 设置供应商名称，取基线中保存的快照，不读取配置管理中的模型当前值
 * @method string getModelName() 获取模型名称
 * @method void setModelName(string $ModelName) 设置模型名称
 * @method string getVersion() 获取模型版本，历史基线为空时按空值参与匹配，不与非空值合并
 * @method void setVersion(string $Version) 设置模型版本，历史基线为空时按空值参与匹配，不与非空值合并
 * @method string getGPUType() 获取模型卡型，历史基线为空时按空值参与匹配，不与非空值合并
 * @method void setGPUType(string $GPUType) 设置模型卡型，历史基线为空时按空值参与匹配，不与非空值合并
 */
class ComparisonModelIdentity extends AbstractModel
{
    /**
     * @var string 供应商名称，取基线中保存的快照，不读取配置管理中的模型当前值
     */
    public $SupplierName;

    /**
     * @var string 模型名称
     */
    public $ModelName;

    /**
     * @var string 模型版本，历史基线为空时按空值参与匹配，不与非空值合并
     */
    public $Version;

    /**
     * @var string 模型卡型，历史基线为空时按空值参与匹配，不与非空值合并
     */
    public $GPUType;

    /**
     * @param string $SupplierName 供应商名称，取基线中保存的快照，不读取配置管理中的模型当前值
     * @param string $ModelName 模型名称
     * @param string $Version 模型版本，历史基线为空时按空值参与匹配，不与非空值合并
     * @param string $GPUType 模型卡型，历史基线为空时按空值参与匹配，不与非空值合并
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
        if (array_key_exists("SupplierName",$param) and $param["SupplierName"] !== null) {
            $this->SupplierName = $param["SupplierName"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("GPUType",$param) and $param["GPUType"] !== null) {
            $this->GPUType = $param["GPUType"];
        }
    }
}
