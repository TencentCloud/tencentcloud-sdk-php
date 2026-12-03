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
namespace TencentCloud\Tse\V20201207\Models;
use TencentCloud\Common\AbstractModel;

/**
 * zk的系统参数描述
 *
 * @method string getConfigName() 获取参数名称
 * @method void setConfigName(string $ConfigName) 设置参数名称
 * @method string getCurrentValue() 获取当前运行参数值
 * @method void setCurrentValue(string $CurrentValue) 设置当前运行参数值
 * @method string getConfigType() 获取配置的类型说明	
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setConfigType(string $ConfigType) 设置配置的类型说明	
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getConfigTypeLimit() 获取配置类型的限制描述
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setConfigTypeLimit(string $ConfigTypeLimit) 设置配置类型的限制描述
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDefaultValue() 获取默认运行参数值
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDefaultValue(string $DefaultValue) 设置默认运行参数值
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDesc() 获取参数描述说明
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDesc(string $Desc) 设置参数描述说明
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getReadOnly() 获取true表示只读，不支持修改
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setReadOnly(boolean $ReadOnly) 设置true表示只读，不支持修改
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getGroupName() 获取对应的分组:zoo、sasl、env
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setGroupName(string $GroupName) 设置对应的分组:zoo、sasl、env
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDependencyConfigs() 获取依赖的配置项，需要同时满足
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDependencyConfigs(string $DependencyConfigs) 设置依赖的配置项，需要同时满足
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getGroupNameDesc() 获取分组中文显示名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setGroupNameDesc(string $GroupNameDesc) 设置分组中文显示名称
注意：此字段可能返回 null，表示取不到有效值。
 */
class ZooKeeperConfigInfo extends AbstractModel
{
    /**
     * @var string 参数名称
     */
    public $ConfigName;

    /**
     * @var string 当前运行参数值
     */
    public $CurrentValue;

    /**
     * @var string 配置的类型说明	
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ConfigType;

    /**
     * @var string 配置类型的限制描述
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ConfigTypeLimit;

    /**
     * @var string 默认运行参数值
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DefaultValue;

    /**
     * @var string 参数描述说明
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Desc;

    /**
     * @var boolean true表示只读，不支持修改
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ReadOnly;

    /**
     * @var string 对应的分组:zoo、sasl、env
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $GroupName;

    /**
     * @var string 依赖的配置项，需要同时满足
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DependencyConfigs;

    /**
     * @var string 分组中文显示名称
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $GroupNameDesc;

    /**
     * @param string $ConfigName 参数名称
     * @param string $CurrentValue 当前运行参数值
     * @param string $ConfigType 配置的类型说明	
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ConfigTypeLimit 配置类型的限制描述
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DefaultValue 默认运行参数值
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Desc 参数描述说明
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $ReadOnly true表示只读，不支持修改
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $GroupName 对应的分组:zoo、sasl、env
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DependencyConfigs 依赖的配置项，需要同时满足
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $GroupNameDesc 分组中文显示名称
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
        if (array_key_exists("ConfigName",$param) and $param["ConfigName"] !== null) {
            $this->ConfigName = $param["ConfigName"];
        }

        if (array_key_exists("CurrentValue",$param) and $param["CurrentValue"] !== null) {
            $this->CurrentValue = $param["CurrentValue"];
        }

        if (array_key_exists("ConfigType",$param) and $param["ConfigType"] !== null) {
            $this->ConfigType = $param["ConfigType"];
        }

        if (array_key_exists("ConfigTypeLimit",$param) and $param["ConfigTypeLimit"] !== null) {
            $this->ConfigTypeLimit = $param["ConfigTypeLimit"];
        }

        if (array_key_exists("DefaultValue",$param) and $param["DefaultValue"] !== null) {
            $this->DefaultValue = $param["DefaultValue"];
        }

        if (array_key_exists("Desc",$param) and $param["Desc"] !== null) {
            $this->Desc = $param["Desc"];
        }

        if (array_key_exists("ReadOnly",$param) and $param["ReadOnly"] !== null) {
            $this->ReadOnly = $param["ReadOnly"];
        }

        if (array_key_exists("GroupName",$param) and $param["GroupName"] !== null) {
            $this->GroupName = $param["GroupName"];
        }

        if (array_key_exists("DependencyConfigs",$param) and $param["DependencyConfigs"] !== null) {
            $this->DependencyConfigs = $param["DependencyConfigs"];
        }

        if (array_key_exists("GroupNameDesc",$param) and $param["GroupNameDesc"] !== null) {
            $this->GroupNameDesc = $param["GroupNameDesc"];
        }
    }
}
