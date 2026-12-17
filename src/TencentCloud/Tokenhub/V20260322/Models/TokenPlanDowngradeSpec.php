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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Token Plan企业版降配预检信息
 *
 * @method boolean getEnabled() 获取<p>是否可降配</p>
 * @method void setEnabled(boolean $Enabled) 设置<p>是否可降配</p>
 * @method integer getMinDowngradeSpec() 获取<p>最低可降配（步长归整后）的套餐规格，不可降配时为 0。套餐类型为专业套餐（enterprise），单位取值为积分；轻享套餐（enterprise-auto），单位取值为 tokens。</p>
 * @method void setMinDowngradeSpec(integer $MinDowngradeSpec) 设置<p>最低可降配（步长归整后）的套餐规格，不可降配时为 0。套餐类型为专业套餐（enterprise），单位取值为积分；轻享套餐（enterprise-auto），单位取值为 tokens。</p>
 * @method string getMessage() 获取<p>降配预检结果原因说明</p>
 * @method void setMessage(string $Message) 设置<p>降配预检结果原因说明</p>
 * @method array getReasonCodes() 获取<p>不可降配原因码列表</p>
 * @method void setReasonCodes(array $ReasonCodes) 设置<p>不可降配原因码列表</p>
 */
class TokenPlanDowngradeSpec extends AbstractModel
{
    /**
     * @var boolean <p>是否可降配</p>
     */
    public $Enabled;

    /**
     * @var integer <p>最低可降配（步长归整后）的套餐规格，不可降配时为 0。套餐类型为专业套餐（enterprise），单位取值为积分；轻享套餐（enterprise-auto），单位取值为 tokens。</p>
     */
    public $MinDowngradeSpec;

    /**
     * @var string <p>降配预检结果原因说明</p>
     */
    public $Message;

    /**
     * @var array <p>不可降配原因码列表</p>
     */
    public $ReasonCodes;

    /**
     * @param boolean $Enabled <p>是否可降配</p>
     * @param integer $MinDowngradeSpec <p>最低可降配（步长归整后）的套餐规格，不可降配时为 0。套餐类型为专业套餐（enterprise），单位取值为积分；轻享套餐（enterprise-auto），单位取值为 tokens。</p>
     * @param string $Message <p>降配预检结果原因说明</p>
     * @param array $ReasonCodes <p>不可降配原因码列表</p>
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
        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("MinDowngradeSpec",$param) and $param["MinDowngradeSpec"] !== null) {
            $this->MinDowngradeSpec = $param["MinDowngradeSpec"];
        }

        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }

        if (array_key_exists("ReasonCodes",$param) and $param["ReasonCodes"] !== null) {
            $this->ReasonCodes = $param["ReasonCodes"];
        }
    }
}
