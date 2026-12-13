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
namespace TencentCloud\Captcha\V20190722\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 验证码拼装Rce结果，Rce结果部分
 *
 * @method string getUserId() 获取<p>用户ID</p>
 * @method void setUserId(string $UserId) 设置<p>用户ID</p>
 * @method integer getPostTime() 获取<p>操作时间戳</p>
 * @method void setPostTime(integer $PostTime) 设置<p>操作时间戳</p>
 * @method string getAssociateAccount() 获取<p>业务参数</p>
 * @method void setAssociateAccount(string $AssociateAccount) 设置<p>业务参数</p>
 * @method string getUserIp() 获取<p>用户Ip</p>
 * @method void setUserIp(string $UserIp) 设置<p>用户Ip</p>
 * @method string getRiskLevel() 获取<p>风险等级</p>
 * @method void setRiskLevel(string $RiskLevel) 设置<p>风险等级</p>
 * @method array getRiskType() 获取<p>风险类型</p>
 * @method void setRiskType(array $RiskType) 设置<p>风险类型</p>
 * @method string getConstId() 获取<p>设备唯一ID</p>
 * @method void setConstId(string $ConstId) 设置<p>设备唯一ID</p>
 * @method string getRiskInformation() 获取<p>风险扩展参数</p>
 * @method void setRiskInformation(string $RiskInformation) 设置<p>风险扩展参数</p>
 */
class RceResult extends AbstractModel
{
    /**
     * @var string <p>用户ID</p>
     */
    public $UserId;

    /**
     * @var integer <p>操作时间戳</p>
     */
    public $PostTime;

    /**
     * @var string <p>业务参数</p>
     */
    public $AssociateAccount;

    /**
     * @var string <p>用户Ip</p>
     */
    public $UserIp;

    /**
     * @var string <p>风险等级</p>
     */
    public $RiskLevel;

    /**
     * @var array <p>风险类型</p>
     */
    public $RiskType;

    /**
     * @var string <p>设备唯一ID</p>
     */
    public $ConstId;

    /**
     * @var string <p>风险扩展参数</p>
     */
    public $RiskInformation;

    /**
     * @param string $UserId <p>用户ID</p>
     * @param integer $PostTime <p>操作时间戳</p>
     * @param string $AssociateAccount <p>业务参数</p>
     * @param string $UserIp <p>用户Ip</p>
     * @param string $RiskLevel <p>风险等级</p>
     * @param array $RiskType <p>风险类型</p>
     * @param string $ConstId <p>设备唯一ID</p>
     * @param string $RiskInformation <p>风险扩展参数</p>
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
        if (array_key_exists("UserId",$param) and $param["UserId"] !== null) {
            $this->UserId = $param["UserId"];
        }

        if (array_key_exists("PostTime",$param) and $param["PostTime"] !== null) {
            $this->PostTime = $param["PostTime"];
        }

        if (array_key_exists("AssociateAccount",$param) and $param["AssociateAccount"] !== null) {
            $this->AssociateAccount = $param["AssociateAccount"];
        }

        if (array_key_exists("UserIp",$param) and $param["UserIp"] !== null) {
            $this->UserIp = $param["UserIp"];
        }

        if (array_key_exists("RiskLevel",$param) and $param["RiskLevel"] !== null) {
            $this->RiskLevel = $param["RiskLevel"];
        }

        if (array_key_exists("RiskType",$param) and $param["RiskType"] !== null) {
            $this->RiskType = $param["RiskType"];
        }

        if (array_key_exists("ConstId",$param) and $param["ConstId"] !== null) {
            $this->ConstId = $param["ConstId"];
        }

        if (array_key_exists("RiskInformation",$param) and $param["RiskInformation"] !== null) {
            $this->RiskInformation = $param["RiskInformation"];
        }
    }
}
