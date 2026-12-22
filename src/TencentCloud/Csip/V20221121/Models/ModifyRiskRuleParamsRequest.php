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
 * ModifyRiskRuleParams请求参数结构体
 *
 * @method string getParams() 获取<p>自定义配置内容</p>
 * @method void setParams(string $Params) 设置<p>自定义配置内容</p>
 * @method string getRuleID() 获取<p>规则ID</p>
 * @method void setRuleID(string $RuleID) 设置<p>规则ID</p>
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 * @method array getUserAppIDs() 获取<p>用户AppID</p>
 * @method void setUserAppIDs(array $UserAppIDs) 设置<p>用户AppID</p>
 */
class ModifyRiskRuleParamsRequest extends AbstractModel
{
    /**
     * @var string <p>自定义配置内容</p>
     */
    public $Params;

    /**
     * @var string <p>规则ID</p>
     */
    public $RuleID;

    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @var array <p>用户AppID</p>
     */
    public $UserAppIDs;

    /**
     * @param string $Params <p>自定义配置内容</p>
     * @param string $RuleID <p>规则ID</p>
     * @param array $MemberId <p>集团账号的成员id</p>
     * @param array $UserAppIDs <p>用户AppID</p>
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
        if (array_key_exists("Params",$param) and $param["Params"] !== null) {
            $this->Params = $param["Params"];
        }

        if (array_key_exists("RuleID",$param) and $param["RuleID"] !== null) {
            $this->RuleID = $param["RuleID"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("UserAppIDs",$param) and $param["UserAppIDs"] !== null) {
            $this->UserAppIDs = $param["UserAppIDs"];
        }
    }
}
