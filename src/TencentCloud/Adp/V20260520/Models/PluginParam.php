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
namespace TencentCloud\Adp\V20260520\Models;
use TencentCloud\Common\AbstractModel;

/**
 * MCP插件参数信息
 *
 * @method boolean getIsGlobalHidden() 获取<p>参数配置是否隐藏不可见</p>
 * @method void setIsGlobalHidden(boolean $IsGlobalHidden) 设置<p>参数配置是否隐藏不可见</p>
 * @method boolean getIsRequired() 获取<p>参数是否必填</p>
 * @method void setIsRequired(boolean $IsRequired) 设置<p>参数是否必填</p>
 * @method string getName() 获取<p>参数名称</p>
 * @method void setName(string $Name) 设置<p>参数名称</p>
 * @method string getValue() 获取<p>参数值</p>
 * @method void setValue(string $Value) 设置<p>参数值</p>
 * @method ParamValueConfig getDefaultValueConfig() 获取<p>默认值配置</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDefaultValueConfig(ParamValueConfig $DefaultValueConfig) 设置<p>默认值配置</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class PluginParam extends AbstractModel
{
    /**
     * @var boolean <p>参数配置是否隐藏不可见</p>
     */
    public $IsGlobalHidden;

    /**
     * @var boolean <p>参数是否必填</p>
     */
    public $IsRequired;

    /**
     * @var string <p>参数名称</p>
     */
    public $Name;

    /**
     * @var string <p>参数值</p>
     */
    public $Value;

    /**
     * @var ParamValueConfig <p>默认值配置</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DefaultValueConfig;

    /**
     * @param boolean $IsGlobalHidden <p>参数配置是否隐藏不可见</p>
     * @param boolean $IsRequired <p>参数是否必填</p>
     * @param string $Name <p>参数名称</p>
     * @param string $Value <p>参数值</p>
     * @param ParamValueConfig $DefaultValueConfig <p>默认值配置</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("IsGlobalHidden",$param) and $param["IsGlobalHidden"] !== null) {
            $this->IsGlobalHidden = $param["IsGlobalHidden"];
        }

        if (array_key_exists("IsRequired",$param) and $param["IsRequired"] !== null) {
            $this->IsRequired = $param["IsRequired"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }

        if (array_key_exists("DefaultValueConfig",$param) and $param["DefaultValueConfig"] !== null) {
            $this->DefaultValueConfig = new ParamValueConfig();
            $this->DefaultValueConfig->deserialize($param["DefaultValueConfig"]);
        }
    }
}
