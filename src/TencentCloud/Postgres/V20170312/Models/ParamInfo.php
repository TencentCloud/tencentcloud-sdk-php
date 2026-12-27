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
namespace TencentCloud\Postgres\V20170312\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 参数详情
 *
 * @method integer getID() 获取<p>参数ID</p>
 * @method void setID(integer $ID) 设置<p>参数ID</p>
 * @method string getName() 获取<p>参数名</p>
 * @method void setName(string $Name) 设置<p>参数名</p>
 * @method string getParamValueType() 获取<p>参数值类型：integer（整型）、real（浮点型）、bool（布尔型）、enum（枚举类型）、mutil_enum（枚举类型、支持多选）。<br>当参数类型为integer（整型）、real（浮点型）时，参数的取值范围根据返回值的Max、Min确定；<br>当参数类型为bool（布尔型）时，参数设置值取值范围是true | false；<br>当参数类型为enum（枚举类型）、mutil_enum（多枚举类型）时，参数的取值范围由返回值中的EnumValue确定。</p>
 * @method void setParamValueType(string $ParamValueType) 设置<p>参数值类型：integer（整型）、real（浮点型）、bool（布尔型）、enum（枚举类型）、mutil_enum（枚举类型、支持多选）。<br>当参数类型为integer（整型）、real（浮点型）时，参数的取值范围根据返回值的Max、Min确定；<br>当参数类型为bool（布尔型）时，参数设置值取值范围是true | false；<br>当参数类型为enum（枚举类型）、mutil_enum（多枚举类型）时，参数的取值范围由返回值中的EnumValue确定。</p>
 * @method string getUnit() 获取<p>参数值 单位。参数没有单位时，该字段返回空</p>
 * @method void setUnit(string $Unit) 设置<p>参数值 单位。参数没有单位时，该字段返回空</p>
 * @method string getDefaultValue() 获取<p>参数默认值。以字符串形式返回</p>
 * @method void setDefaultValue(string $DefaultValue) 设置<p>参数默认值。以字符串形式返回</p>
 * @method string getCurrentValue() 获取<p>查询实例参数时返回当前运行值，公式表达式见 Func。查询模板时，固定值参数返回配置值，使用平台默认公式的参数返回空字符串，使用自定义公式的参数返回完整表达式。</p>
 * @method void setCurrentValue(string $CurrentValue) 设置<p>查询实例参数时返回当前运行值，公式表达式见 Func。查询模板时，固定值参数返回配置值，使用平台默认公式的参数返回空字符串，使用自定义公式的参数返回完整表达式。</p>
 * @method float getMax() 获取<p>数值类型参数允许的最大值。适用于 integer 和 real 类型。</p>
 * @method void setMax(float $Max) 设置<p>数值类型参数允许的最大值。适用于 integer 和 real 类型。</p>
 * @method array getEnumValue() 获取<p>枚举类型参数的可选值列表。示例为 wal_level 参数的可选值。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEnumValue(array $EnumValue) 设置<p>枚举类型参数的可选值列表。示例为 wal_level 参数的可选值。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getMin() 获取<p>数值类型参数允许的最小值。适用于 integer 和 real 类型。</p>
 * @method void setMin(float $Min) 设置<p>数值类型参数允许的最小值。适用于 integer 和 real 类型。</p>
 * @method string getParamDescriptionCH() 获取<p>参数中文描述</p>
 * @method void setParamDescriptionCH(string $ParamDescriptionCH) 设置<p>参数中文描述</p>
 * @method string getParamDescriptionEN() 获取<p>参数英文描述</p>
 * @method void setParamDescriptionEN(string $ParamDescriptionEN) 设置<p>参数英文描述</p>
 * @method boolean getNeedReboot() 获取<p>参数修改，是否重启生效。（true为需要，false为不需要）</p>
 * @method void setNeedReboot(boolean $NeedReboot) 设置<p>参数修改，是否重启生效。（true为需要，false为不需要）</p>
 * @method string getClassificationCN() 获取<p>参数中文分类</p>
 * @method void setClassificationCN(string $ClassificationCN) 设置<p>参数中文分类</p>
 * @method string getClassificationEN() 获取<p>参数英文分类</p>
 * @method void setClassificationEN(string $ClassificationEN) 设置<p>参数英文分类</p>
 * @method boolean getSpecRelated() 获取<p>参数是否与实例规格相关。true 表示相关，false 表示无关。</p>
 * @method void setSpecRelated(boolean $SpecRelated) 设置<p>参数是否与实例规格相关。true 表示相关，false 表示无关。</p>
 * @method boolean getAdvanced() 获取<p>是否为重点参数。（true为重点参数，修改是需要重点关注，可能会影响实例性能）</p>
 * @method void setAdvanced(boolean $Advanced) 设置<p>是否为重点参数。（true为重点参数，修改是需要重点关注，可能会影响实例性能）</p>
 * @method string getLastModifyTime() 获取<p>参数最后一次修改时间</p>
 * @method void setLastModifyTime(string $LastModifyTime) 设置<p>参数最后一次修改时间</p>
 * @method integer getStandbyRelated() 获取<p>参数主备制约，0：无主备制约关系，1:备机参数值需比主机大，2:主机参数值需比备机大</p>
 * @method void setStandbyRelated(integer $StandbyRelated) 设置<p>参数主备制约，0：无主备制约关系，1:备机参数值需比主机大，2:主机参数值需比备机大</p>
 * @method array getVersionRelationSet() 获取<p>参数版本关联信息，内容为相应内核版本下的参数详细信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVersionRelationSet(array $VersionRelationSet) 设置<p>参数版本关联信息，内容为相应内核版本下的参数详细信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getSpecRelationSet() 获取<p>参数规格关联信息，内容为相应规格下的参数详细信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSpecRelationSet(array $SpecRelationSet) 设置<p>参数规格关联信息，内容为相应规格下的参数详细信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getSupportFunc() 获取<p>该参数是否支持公式。<code>true</code> 表示支持公式。</p>
 * @method void setSupportFunc(boolean $SupportFunc) 设置<p>该参数是否支持公式。<code>true</code> 表示支持公式。</p>
 * @method boolean getIsFunc() 获取<p>该参数当前是否使用公式。<code>true</code> 表示当前使用公式。</p>
 * @method void setIsFunc(boolean $IsFunc) 设置<p>该参数当前是否使用公式。<code>true</code> 表示当前使用公式。</p>
 * @method string getFuncPattern() 获取<p>公式模板。%d 表示可调整的系数，分数的分子和分母各占一个 %d。仅在参数支持公式时返回。</p>
 * @method void setFuncPattern(string $FuncPattern) 设置<p>公式模板。%d 表示可调整的系数，分数的分子和分母各占一个 %d。仅在参数支持公式时返回。</p>
 * @method string getFunc() 获取<p>当前使用的公式。采用公式模式且存在当前公式时返回。</p>
 * @method void setFunc(string $Func) 设置<p>当前使用的公式。采用公式模式且存在当前公式时返回。</p>
 * @method string getFuncPatternArgs() 获取<p>平台默认公式的完整表达式，包含默认系数。仅在参数支持公式时返回。</p>
 * @method void setFuncPatternArgs(string $FuncPatternArgs) 设置<p>平台默认公式的完整表达式，包含默认系数。仅在参数支持公式时返回。</p>
 */
class ParamInfo extends AbstractModel
{
    /**
     * @var integer <p>参数ID</p>
     */
    public $ID;

    /**
     * @var string <p>参数名</p>
     */
    public $Name;

    /**
     * @var string <p>参数值类型：integer（整型）、real（浮点型）、bool（布尔型）、enum（枚举类型）、mutil_enum（枚举类型、支持多选）。<br>当参数类型为integer（整型）、real（浮点型）时，参数的取值范围根据返回值的Max、Min确定；<br>当参数类型为bool（布尔型）时，参数设置值取值范围是true | false；<br>当参数类型为enum（枚举类型）、mutil_enum（多枚举类型）时，参数的取值范围由返回值中的EnumValue确定。</p>
     */
    public $ParamValueType;

    /**
     * @var string <p>参数值 单位。参数没有单位时，该字段返回空</p>
     */
    public $Unit;

    /**
     * @var string <p>参数默认值。以字符串形式返回</p>
     */
    public $DefaultValue;

    /**
     * @var string <p>查询实例参数时返回当前运行值，公式表达式见 Func。查询模板时，固定值参数返回配置值，使用平台默认公式的参数返回空字符串，使用自定义公式的参数返回完整表达式。</p>
     */
    public $CurrentValue;

    /**
     * @var float <p>数值类型参数允许的最大值。适用于 integer 和 real 类型。</p>
     */
    public $Max;

    /**
     * @var array <p>枚举类型参数的可选值列表。示例为 wal_level 参数的可选值。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EnumValue;

    /**
     * @var float <p>数值类型参数允许的最小值。适用于 integer 和 real 类型。</p>
     */
    public $Min;

    /**
     * @var string <p>参数中文描述</p>
     */
    public $ParamDescriptionCH;

    /**
     * @var string <p>参数英文描述</p>
     */
    public $ParamDescriptionEN;

    /**
     * @var boolean <p>参数修改，是否重启生效。（true为需要，false为不需要）</p>
     */
    public $NeedReboot;

    /**
     * @var string <p>参数中文分类</p>
     */
    public $ClassificationCN;

    /**
     * @var string <p>参数英文分类</p>
     */
    public $ClassificationEN;

    /**
     * @var boolean <p>参数是否与实例规格相关。true 表示相关，false 表示无关。</p>
     */
    public $SpecRelated;

    /**
     * @var boolean <p>是否为重点参数。（true为重点参数，修改是需要重点关注，可能会影响实例性能）</p>
     */
    public $Advanced;

    /**
     * @var string <p>参数最后一次修改时间</p>
     */
    public $LastModifyTime;

    /**
     * @var integer <p>参数主备制约，0：无主备制约关系，1:备机参数值需比主机大，2:主机参数值需比备机大</p>
     */
    public $StandbyRelated;

    /**
     * @var array <p>参数版本关联信息，内容为相应内核版本下的参数详细信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $VersionRelationSet;

    /**
     * @var array <p>参数规格关联信息，内容为相应规格下的参数详细信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SpecRelationSet;

    /**
     * @var boolean <p>该参数是否支持公式。<code>true</code> 表示支持公式。</p>
     */
    public $SupportFunc;

    /**
     * @var boolean <p>该参数当前是否使用公式。<code>true</code> 表示当前使用公式。</p>
     */
    public $IsFunc;

    /**
     * @var string <p>公式模板。%d 表示可调整的系数，分数的分子和分母各占一个 %d。仅在参数支持公式时返回。</p>
     */
    public $FuncPattern;

    /**
     * @var string <p>当前使用的公式。采用公式模式且存在当前公式时返回。</p>
     */
    public $Func;

    /**
     * @var string <p>平台默认公式的完整表达式，包含默认系数。仅在参数支持公式时返回。</p>
     */
    public $FuncPatternArgs;

    /**
     * @param integer $ID <p>参数ID</p>
     * @param string $Name <p>参数名</p>
     * @param string $ParamValueType <p>参数值类型：integer（整型）、real（浮点型）、bool（布尔型）、enum（枚举类型）、mutil_enum（枚举类型、支持多选）。<br>当参数类型为integer（整型）、real（浮点型）时，参数的取值范围根据返回值的Max、Min确定；<br>当参数类型为bool（布尔型）时，参数设置值取值范围是true | false；<br>当参数类型为enum（枚举类型）、mutil_enum（多枚举类型）时，参数的取值范围由返回值中的EnumValue确定。</p>
     * @param string $Unit <p>参数值 单位。参数没有单位时，该字段返回空</p>
     * @param string $DefaultValue <p>参数默认值。以字符串形式返回</p>
     * @param string $CurrentValue <p>查询实例参数时返回当前运行值，公式表达式见 Func。查询模板时，固定值参数返回配置值，使用平台默认公式的参数返回空字符串，使用自定义公式的参数返回完整表达式。</p>
     * @param float $Max <p>数值类型参数允许的最大值。适用于 integer 和 real 类型。</p>
     * @param array $EnumValue <p>枚举类型参数的可选值列表。示例为 wal_level 参数的可选值。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Min <p>数值类型参数允许的最小值。适用于 integer 和 real 类型。</p>
     * @param string $ParamDescriptionCH <p>参数中文描述</p>
     * @param string $ParamDescriptionEN <p>参数英文描述</p>
     * @param boolean $NeedReboot <p>参数修改，是否重启生效。（true为需要，false为不需要）</p>
     * @param string $ClassificationCN <p>参数中文分类</p>
     * @param string $ClassificationEN <p>参数英文分类</p>
     * @param boolean $SpecRelated <p>参数是否与实例规格相关。true 表示相关，false 表示无关。</p>
     * @param boolean $Advanced <p>是否为重点参数。（true为重点参数，修改是需要重点关注，可能会影响实例性能）</p>
     * @param string $LastModifyTime <p>参数最后一次修改时间</p>
     * @param integer $StandbyRelated <p>参数主备制约，0：无主备制约关系，1:备机参数值需比主机大，2:主机参数值需比备机大</p>
     * @param array $VersionRelationSet <p>参数版本关联信息，内容为相应内核版本下的参数详细信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $SpecRelationSet <p>参数规格关联信息，内容为相应规格下的参数详细信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $SupportFunc <p>该参数是否支持公式。<code>true</code> 表示支持公式。</p>
     * @param boolean $IsFunc <p>该参数当前是否使用公式。<code>true</code> 表示当前使用公式。</p>
     * @param string $FuncPattern <p>公式模板。%d 表示可调整的系数，分数的分子和分母各占一个 %d。仅在参数支持公式时返回。</p>
     * @param string $Func <p>当前使用的公式。采用公式模式且存在当前公式时返回。</p>
     * @param string $FuncPatternArgs <p>平台默认公式的完整表达式，包含默认系数。仅在参数支持公式时返回。</p>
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
        if (array_key_exists("ID",$param) and $param["ID"] !== null) {
            $this->ID = $param["ID"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("ParamValueType",$param) and $param["ParamValueType"] !== null) {
            $this->ParamValueType = $param["ParamValueType"];
        }

        if (array_key_exists("Unit",$param) and $param["Unit"] !== null) {
            $this->Unit = $param["Unit"];
        }

        if (array_key_exists("DefaultValue",$param) and $param["DefaultValue"] !== null) {
            $this->DefaultValue = $param["DefaultValue"];
        }

        if (array_key_exists("CurrentValue",$param) and $param["CurrentValue"] !== null) {
            $this->CurrentValue = $param["CurrentValue"];
        }

        if (array_key_exists("Max",$param) and $param["Max"] !== null) {
            $this->Max = $param["Max"];
        }

        if (array_key_exists("EnumValue",$param) and $param["EnumValue"] !== null) {
            $this->EnumValue = $param["EnumValue"];
        }

        if (array_key_exists("Min",$param) and $param["Min"] !== null) {
            $this->Min = $param["Min"];
        }

        if (array_key_exists("ParamDescriptionCH",$param) and $param["ParamDescriptionCH"] !== null) {
            $this->ParamDescriptionCH = $param["ParamDescriptionCH"];
        }

        if (array_key_exists("ParamDescriptionEN",$param) and $param["ParamDescriptionEN"] !== null) {
            $this->ParamDescriptionEN = $param["ParamDescriptionEN"];
        }

        if (array_key_exists("NeedReboot",$param) and $param["NeedReboot"] !== null) {
            $this->NeedReboot = $param["NeedReboot"];
        }

        if (array_key_exists("ClassificationCN",$param) and $param["ClassificationCN"] !== null) {
            $this->ClassificationCN = $param["ClassificationCN"];
        }

        if (array_key_exists("ClassificationEN",$param) and $param["ClassificationEN"] !== null) {
            $this->ClassificationEN = $param["ClassificationEN"];
        }

        if (array_key_exists("SpecRelated",$param) and $param["SpecRelated"] !== null) {
            $this->SpecRelated = $param["SpecRelated"];
        }

        if (array_key_exists("Advanced",$param) and $param["Advanced"] !== null) {
            $this->Advanced = $param["Advanced"];
        }

        if (array_key_exists("LastModifyTime",$param) and $param["LastModifyTime"] !== null) {
            $this->LastModifyTime = $param["LastModifyTime"];
        }

        if (array_key_exists("StandbyRelated",$param) and $param["StandbyRelated"] !== null) {
            $this->StandbyRelated = $param["StandbyRelated"];
        }

        if (array_key_exists("VersionRelationSet",$param) and $param["VersionRelationSet"] !== null) {
            $this->VersionRelationSet = [];
            foreach ($param["VersionRelationSet"] as $key => $value){
                $obj = new ParamVersionRelation();
                $obj->deserialize($value);
                array_push($this->VersionRelationSet, $obj);
            }
        }

        if (array_key_exists("SpecRelationSet",$param) and $param["SpecRelationSet"] !== null) {
            $this->SpecRelationSet = [];
            foreach ($param["SpecRelationSet"] as $key => $value){
                $obj = new ParamSpecRelation();
                $obj->deserialize($value);
                array_push($this->SpecRelationSet, $obj);
            }
        }

        if (array_key_exists("SupportFunc",$param) and $param["SupportFunc"] !== null) {
            $this->SupportFunc = $param["SupportFunc"];
        }

        if (array_key_exists("IsFunc",$param) and $param["IsFunc"] !== null) {
            $this->IsFunc = $param["IsFunc"];
        }

        if (array_key_exists("FuncPattern",$param) and $param["FuncPattern"] !== null) {
            $this->FuncPattern = $param["FuncPattern"];
        }

        if (array_key_exists("Func",$param) and $param["Func"] !== null) {
            $this->Func = $param["Func"];
        }

        if (array_key_exists("FuncPatternArgs",$param) and $param["FuncPatternArgs"] !== null) {
            $this->FuncPatternArgs = $param["FuncPatternArgs"];
        }
    }
}
