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
 * DescribeSystemCompliancePack返回参数结构体
 *
 * @method string getCompliancePackId() 获取<p>合规包ID</p>
 * @method void setCompliancePackId(string $CompliancePackId) 设置<p>合规包ID</p>
 * @method string getCompliancePackName() 获取<p>合规包名称</p>
 * @method void setCompliancePackName(string $CompliancePackName) 设置<p>合规包名称</p>
 * @method string getDescription() 获取<p>合规包描述</p>
 * @method void setDescription(string $Description) 设置<p>合规包描述</p>
 * @method integer getRiskLevel() 获取<p>风险等级</p>
 * @method void setRiskLevel(integer $RiskLevel) 设置<p>风险等级</p>
 * @method array getConfigRules() 获取<p>合规包规则列表</p>
 * @method void setConfigRules(array $ConfigRules) 设置<p>合规包规则列表</p>
 * @method string getCompliancePackNameEn() 获取<p>合规包名称英文字段</p>
 * @method void setCompliancePackNameEn(string $CompliancePackNameEn) 设置<p>合规包名称英文字段</p>
 * @method string getDescriptionEn() 获取<p>描述英文字段</p>
 * @method void setDescriptionEn(string $DescriptionEn) 设置<p>描述英文字段</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeSystemCompliancePackResponse extends AbstractModel
{
    /**
     * @var string <p>合规包ID</p>
     */
    public $CompliancePackId;

    /**
     * @var string <p>合规包名称</p>
     */
    public $CompliancePackName;

    /**
     * @var string <p>合规包描述</p>
     */
    public $Description;

    /**
     * @var integer <p>风险等级</p>
     */
    public $RiskLevel;

    /**
     * @var array <p>合规包规则列表</p>
     */
    public $ConfigRules;

    /**
     * @var string <p>合规包名称英文字段</p>
     */
    public $CompliancePackNameEn;

    /**
     * @var string <p>描述英文字段</p>
     */
    public $DescriptionEn;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $CompliancePackId <p>合规包ID</p>
     * @param string $CompliancePackName <p>合规包名称</p>
     * @param string $Description <p>合规包描述</p>
     * @param integer $RiskLevel <p>风险等级</p>
     * @param array $ConfigRules <p>合规包规则列表</p>
     * @param string $CompliancePackNameEn <p>合规包名称英文字段</p>
     * @param string $DescriptionEn <p>描述英文字段</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
