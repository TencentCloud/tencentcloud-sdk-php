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
namespace TencentCloud\Fwm\V20250611\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 账号基本信息，主要有 Uin 和 AppId
 *
 * @method string getAppId() 获取<p>租户appid</p>
 * @method void setAppId(string $AppId) 设置<p>租户appid</p>
 * @method string getUin() 获取<p>租户uin</p>
 * @method void setUin(string $Uin) 设置<p>租户uin</p>
 * @method integer getRemainQuota() 获取<p>剩余可用额度</p>
 * @method void setRemainQuota(integer $RemainQuota) 设置<p>剩余可用额度</p>
 * @method string getNickname() 获取<p>租户名称</p>
 * @method void setNickname(string $Nickname) 设置<p>租户名称</p>
 * @method integer getDispatchRuleNum() 获取<p>下发规则数</p>
 * @method void setDispatchRuleNum(integer $DispatchRuleNum) 设置<p>下发规则数</p>
 * @method integer getOriginRuleNum() 获取<p>产品已有规则数</p>
 * @method void setOriginRuleNum(integer $OriginRuleNum) 设置<p>产品已有规则数</p>
 * @method integer getTotalQuota() 获取<p>总额度</p>
 * @method void setTotalQuota(integer $TotalQuota) 设置<p>总额度</p>
 * @method string getMemberId() 获取<p>成员Id</p>
 * @method void setMemberId(string $MemberId) 设置<p>成员Id</p>
 * @method MemberInfo getMember() 获取<p>成员信息</p>
 * @method void setMember(MemberInfo $Member) 设置<p>成员信息</p>
 */
class Account extends AbstractModel
{
    /**
     * @var string <p>租户appid</p>
     */
    public $AppId;

    /**
     * @var string <p>租户uin</p>
     */
    public $Uin;

    /**
     * @var integer <p>剩余可用额度</p>
     */
    public $RemainQuota;

    /**
     * @var string <p>租户名称</p>
     */
    public $Nickname;

    /**
     * @var integer <p>下发规则数</p>
     */
    public $DispatchRuleNum;

    /**
     * @var integer <p>产品已有规则数</p>
     */
    public $OriginRuleNum;

    /**
     * @var integer <p>总额度</p>
     */
    public $TotalQuota;

    /**
     * @var string <p>成员Id</p>
     */
    public $MemberId;

    /**
     * @var MemberInfo <p>成员信息</p>
     */
    public $Member;

    /**
     * @param string $AppId <p>租户appid</p>
     * @param string $Uin <p>租户uin</p>
     * @param integer $RemainQuota <p>剩余可用额度</p>
     * @param string $Nickname <p>租户名称</p>
     * @param integer $DispatchRuleNum <p>下发规则数</p>
     * @param integer $OriginRuleNum <p>产品已有规则数</p>
     * @param integer $TotalQuota <p>总额度</p>
     * @param string $MemberId <p>成员Id</p>
     * @param MemberInfo $Member <p>成员信息</p>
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
        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("RemainQuota",$param) and $param["RemainQuota"] !== null) {
            $this->RemainQuota = $param["RemainQuota"];
        }

        if (array_key_exists("Nickname",$param) and $param["Nickname"] !== null) {
            $this->Nickname = $param["Nickname"];
        }

        if (array_key_exists("DispatchRuleNum",$param) and $param["DispatchRuleNum"] !== null) {
            $this->DispatchRuleNum = $param["DispatchRuleNum"];
        }

        if (array_key_exists("OriginRuleNum",$param) and $param["OriginRuleNum"] !== null) {
            $this->OriginRuleNum = $param["OriginRuleNum"];
        }

        if (array_key_exists("TotalQuota",$param) and $param["TotalQuota"] !== null) {
            $this->TotalQuota = $param["TotalQuota"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("Member",$param) and $param["Member"] !== null) {
            $this->Member = new MemberInfo();
            $this->Member->deserialize($param["Member"]);
        }
    }
}
