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
namespace TencentCloud\Config\V20220802\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 系统合规包信息
 *
 * @method string getCompliancePackId() 获取<p>合规包ID</p>
 * @method void setCompliancePackId(string $CompliancePackId) 设置<p>合规包ID</p>
 * @method string getCompliancePackName() 获取<p>名称</p>
 * @method void setCompliancePackName(string $CompliancePackName) 设置<p>名称</p>
 * @method string getDescription() 获取<p>描述</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDescription(string $Description) 设置<p>描述</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getRiskLevel() 获取<p>合规包风险等级1：高风险。<br>2：中风险。<br>3：低风险。</p>
 * @method void setRiskLevel(integer $RiskLevel) 设置<p>合规包风险等级1：高风险。<br>2：中风险。<br>3：低风险。</p>
 * @method array getConfigRules() 获取<p>合规包规则信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setConfigRules(array $ConfigRules) 设置<p>合规包规则信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCompliancePackNameEn() 获取<p>合规包英文字段</p>
 * @method void setCompliancePackNameEn(string $CompliancePackNameEn) 设置<p>合规包英文字段</p>
 * @method string getDescriptionEn() 获取<p>描述英文字段</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDescriptionEn(string $DescriptionEn) 设置<p>描述英文字段</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class SystemCompliancePack extends AbstractModel
{
    /**
     * @var string <p>合规包ID</p>
     */
    public $CompliancePackId;

    /**
     * @var string <p>名称</p>
     */
    public $CompliancePackName;

    /**
     * @var string <p>描述</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Description;

    /**
     * @var integer <p>合规包风险等级1：高风险。<br>2：中风险。<br>3：低风险。</p>
     */
    public $RiskLevel;

    /**
     * @var array <p>合规包规则信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ConfigRules;

    /**
     * @var string <p>合规包英文字段</p>
     */
    public $CompliancePackNameEn;

    /**
     * @var string <p>描述英文字段</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DescriptionEn;

    /**
     * @param string $CompliancePackId <p>合规包ID</p>
     * @param string $CompliancePackName <p>名称</p>
     * @param string $Description <p>描述</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $RiskLevel <p>合规包风险等级1：高风险。<br>2：中风险。<br>3：低风险。</p>
     * @param array $ConfigRules <p>合规包规则信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CompliancePackNameEn <p>合规包英文字段</p>
     * @param string $DescriptionEn <p>描述英文字段</p>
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
        if (array_key_exists("CompliancePackId",$param) and $param["CompliancePackId"] !== null) {
            $this->CompliancePackId = $param["CompliancePackId"];
        }

        if (array_key_exists("CompliancePackName",$param) and $param["CompliancePackName"] !== null) {
            $this->CompliancePackName = $param["CompliancePackName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("RiskLevel",$param) and $param["RiskLevel"] !== null) {
            $this->RiskLevel = $param["RiskLevel"];
        }

        if (array_key_exists("ConfigRules",$param) and $param["ConfigRules"] !== null) {
            $this->ConfigRules = [];
            foreach ($param["ConfigRules"] as $key => $value){
                $obj = new CompliancePackRuleForManage();
                $obj->deserialize($value);
                array_push($this->ConfigRules, $obj);
            }
        }

        if (array_key_exists("CompliancePackNameEn",$param) and $param["CompliancePackNameEn"] !== null) {
            $this->CompliancePackNameEn = $param["CompliancePackNameEn"];
        }

        if (array_key_exists("DescriptionEn",$param) and $param["DescriptionEn"] !== null) {
            $this->DescriptionEn = $param["DescriptionEn"];
        }
    }
}
