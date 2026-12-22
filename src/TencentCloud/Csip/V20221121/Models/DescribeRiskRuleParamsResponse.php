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
 * DescribeRiskRuleParams返回参数结构体
 *
 * @method string getRuleID() 获取<p>规则ID</p>
 * @method void setRuleID(string $RuleID) 设置<p>规则ID</p>
 * @method string getRuleName() 获取<p>规则名称</p>
 * @method void setRuleName(string $RuleName) 设置<p>规则名称</p>
 * @method array getFields() 获取<p>自定义字段配置</p>
 * @method void setFields(array $Fields) 设置<p>自定义字段配置</p>
 * @method array getAccountParams() 获取<p>当前账号配置信息</p>
 * @method void setAccountParams(array $AccountParams) 设置<p>当前账号配置信息</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeRiskRuleParamsResponse extends AbstractModel
{
    /**
     * @var string <p>规则ID</p>
     */
    public $RuleID;

    /**
     * @var string <p>规则名称</p>
     */
    public $RuleName;

    /**
     * @var array <p>自定义字段配置</p>
     */
    public $Fields;

    /**
     * @var array <p>当前账号配置信息</p>
     */
    public $AccountParams;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $RuleID <p>规则ID</p>
     * @param string $RuleName <p>规则名称</p>
     * @param array $Fields <p>自定义字段配置</p>
     * @param array $AccountParams <p>当前账号配置信息</p>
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
        if (array_key_exists("RuleID",$param) and $param["RuleID"] !== null) {
            $this->RuleID = $param["RuleID"];
        }

        if (array_key_exists("RuleName",$param) and $param["RuleName"] !== null) {
            $this->RuleName = $param["RuleName"];
        }

        if (array_key_exists("Fields",$param) and $param["Fields"] !== null) {
            $this->Fields = [];
            foreach ($param["Fields"] as $key => $value){
                $obj = new RiskRuleParamField();
                $obj->deserialize($value);
                array_push($this->Fields, $obj);
            }
        }

        if (array_key_exists("AccountParams",$param) and $param["AccountParams"] !== null) {
            $this->AccountParams = [];
            foreach ($param["AccountParams"] as $key => $value){
                $obj = new RiskRuleAccountParams();
                $obj->deserialize($value);
                array_push($this->AccountParams, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
