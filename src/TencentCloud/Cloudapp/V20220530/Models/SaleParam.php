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
namespace TencentCloud\Cloudapp\V20220530\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 表示商品 SKU 的单个售卖参数
 *
 * @method string getParamKey() 获取<p>售卖参数标识</p>
 * @method void setParamKey(string $ParamKey) 设置<p>售卖参数标识</p>
 * @method string getParamKeyName() 获取<p>售卖参数的展示名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setParamKeyName(string $ParamKeyName) 设置<p>售卖参数的展示名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getParamId() 获取<p>参数 Id</p>
 * @method void setParamId(string $ParamId) 设置<p>参数 Id</p>
 * @method string getParamValueId() 获取<p>参数值 Id</p>
 * @method void setParamValueId(string $ParamValueId) 设置<p>参数值 Id</p>
 * @method string getParamValue() 获取<p>售卖参数值，当ParamType=Quant时，该值有可能为Null</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setParamValue(string $ParamValue) 设置<p>售卖参数值，当ParamType=Quant时，该值有可能为Null</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getParamValueName() 获取<p>售卖参数值的展示名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setParamValueName(string $ParamValueName) 设置<p>售卖参数值的展示名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getParamType() 获取<p>售卖参数的类型，目前支持枚举类Enum/数量类Quant</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setParamType(string $ParamType) 设置<p>售卖参数的类型，目前支持枚举类Enum/数量类Quant</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getModuleId() 获取<p>模块ID</p>
 * @method void setModuleId(string $ModuleId) 设置<p>模块ID</p>
 * @method string getModuleKey() 获取<p>模块key</p>
 * @method void setModuleKey(string $ModuleKey) 设置<p>模块key</p>
 * @method string getModuleName() 获取<p>模块名称</p>
 * @method void setModuleName(string $ModuleName) 设置<p>模块名称</p>
 * @method string getParamUnit() 获取<p>规格单位</p>
 * @method void setParamUnit(string $ParamUnit) 设置<p>规格单位</p>
 */
class SaleParam extends AbstractModel
{
    /**
     * @var string <p>售卖参数标识</p>
     */
    public $ParamKey;

    /**
     * @var string <p>售卖参数的展示名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ParamKeyName;

    /**
     * @var string <p>参数 Id</p>
     */
    public $ParamId;

    /**
     * @var string <p>参数值 Id</p>
     */
    public $ParamValueId;

    /**
     * @var string <p>售卖参数值，当ParamType=Quant时，该值有可能为Null</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ParamValue;

    /**
     * @var string <p>售卖参数值的展示名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ParamValueName;

    /**
     * @var string <p>售卖参数的类型，目前支持枚举类Enum/数量类Quant</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ParamType;

    /**
     * @var string <p>模块ID</p>
     */
    public $ModuleId;

    /**
     * @var string <p>模块key</p>
     */
    public $ModuleKey;

    /**
     * @var string <p>模块名称</p>
     */
    public $ModuleName;

    /**
     * @var string <p>规格单位</p>
     */
    public $ParamUnit;

    /**
     * @param string $ParamKey <p>售卖参数标识</p>
     * @param string $ParamKeyName <p>售卖参数的展示名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ParamId <p>参数 Id</p>
     * @param string $ParamValueId <p>参数值 Id</p>
     * @param string $ParamValue <p>售卖参数值，当ParamType=Quant时，该值有可能为Null</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ParamValueName <p>售卖参数值的展示名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ParamType <p>售卖参数的类型，目前支持枚举类Enum/数量类Quant</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ModuleId <p>模块ID</p>
     * @param string $ModuleKey <p>模块key</p>
     * @param string $ModuleName <p>模块名称</p>
     * @param string $ParamUnit <p>规格单位</p>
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
        if (array_key_exists("ParamKey",$param) and $param["ParamKey"] !== null) {
            $this->ParamKey = $param["ParamKey"];
        }

        if (array_key_exists("ParamKeyName",$param) and $param["ParamKeyName"] !== null) {
            $this->ParamKeyName = $param["ParamKeyName"];
        }

        if (array_key_exists("ParamId",$param) and $param["ParamId"] !== null) {
            $this->ParamId = $param["ParamId"];
        }

        if (array_key_exists("ParamValueId",$param) and $param["ParamValueId"] !== null) {
            $this->ParamValueId = $param["ParamValueId"];
        }

        if (array_key_exists("ParamValue",$param) and $param["ParamValue"] !== null) {
            $this->ParamValue = $param["ParamValue"];
        }

        if (array_key_exists("ParamValueName",$param) and $param["ParamValueName"] !== null) {
            $this->ParamValueName = $param["ParamValueName"];
        }

        if (array_key_exists("ParamType",$param) and $param["ParamType"] !== null) {
            $this->ParamType = $param["ParamType"];
        }

        if (array_key_exists("ModuleId",$param) and $param["ModuleId"] !== null) {
            $this->ModuleId = $param["ModuleId"];
        }

        if (array_key_exists("ModuleKey",$param) and $param["ModuleKey"] !== null) {
            $this->ModuleKey = $param["ModuleKey"];
        }

        if (array_key_exists("ModuleName",$param) and $param["ModuleName"] !== null) {
            $this->ModuleName = $param["ModuleName"];
        }

        if (array_key_exists("ParamUnit",$param) and $param["ParamUnit"] !== null) {
            $this->ParamUnit = $param["ParamUnit"];
        }
    }
}
