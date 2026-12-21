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
 * ModifyRiskLoginDetectConfigEDR请求参数结构体
 *
 * @method integer getOverseasIPEnable() 获取<p>海外IP登录开关：0-关 1-开</p>
 * @method void setOverseasIPEnable(integer $OverseasIPEnable) 设置<p>海外IP登录开关：0-关 1-开</p>
 * @method integer getOverseasIPLevel() 获取<p>海外IP登录告警等级：0高危，1提示，2中危，3低危 </p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
 * @method void setOverseasIPLevel(integer $OverseasIPLevel) 设置<p>海外IP登录告警等级：0高危，1提示，2中危，3低危 </p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
 * @method integer getUnusualAreaEnable() 获取<p>IP非常用登录地开关：0-关 1-开</p>
 * @method void setUnusualAreaEnable(integer $UnusualAreaEnable) 设置<p>IP非常用登录地开关：0-关 1-开</p>
 * @method integer getUnusualAreaLevel() 获取<p>IP非常用登录地告警等级：0高危，1提示，2中危，3低危 </p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
 * @method void setUnusualAreaLevel(integer $UnusualAreaLevel) 设置<p>IP非常用登录地告警等级：0高危，1提示，2中危，3低危 </p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
 * @method integer getOffWorkTimeEnable() 获取<p>非工作时间登录开关：0-关 1-开</p>
 * @method void setOffWorkTimeEnable(integer $OffWorkTimeEnable) 设置<p>非工作时间登录开关：0-关 1-开</p>
 * @method integer getOffWorkTimeLevel() 获取<p>非工作时间登录告警等级：0高危，1提示，2中危，3低危 </p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
 * @method void setOffWorkTimeLevel(integer $OffWorkTimeLevel) 设置<p>非工作时间登录告警等级：0高危，1提示，2中危，3低危 </p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
 * @method string getWorkTimeStart() 获取<p>合法工作时段起，格式HH:MM，如08:00</p>
 * @method void setWorkTimeStart(string $WorkTimeStart) 设置<p>合法工作时段起，格式HH:MM，如08:00</p>
 * @method string getWorkTimeEnd() 获取<p>合法工作时段止，格式HH:MM，如18:00</p>
 * @method void setWorkTimeEnd(string $WorkTimeEnd) 设置<p>合法工作时段止，格式HH:MM，如18:00</p>
 * @method integer getAutoLearnEnable() 获取<p>登录基线自动学习开关：0-关 1-开</p>
 * @method void setAutoLearnEnable(integer $AutoLearnEnable) 设置<p>登录基线自动学习开关：0-关 1-开</p>
 * @method integer getScope() 获取<p>生效资产范围：0-指定主机（Quuids或TagIds命中） 1-全部主机；Scope=0时Quuids与TagIds不可同时为空</p>
 * @method void setScope(integer $Scope) 设置<p>生效资产范围：0-指定主机（Quuids或TagIds命中） 1-全部主机；Scope=0时Quuids与TagIds不可同时为空</p>
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 * @method string getWorkDays() 获取<p>生效星期，逗号分隔1-7（1=周一），不允许重复或空白项；留空表示全部</p>
 * @method void setWorkDays(string $WorkDays) 设置<p>生效星期，逗号分隔1-7（1=周一），不允许重复或空白项；留空表示全部</p>
 * @method array getQuuids() 获取<p>自选主机QUUID列表（Scope=0时有效）</p>
 * @method void setQuuids(array $Quuids) 设置<p>自选主机QUUID列表（Scope=0时有效）</p>
 * @method array getExcludeQuuids() 获取<p>剔除主机QUUID列表，优先级最高，对所有Scope生效</p>
 * @method void setExcludeQuuids(array $ExcludeQuuids) 设置<p>剔除主机QUUID列表，优先级最高，对所有Scope生效</p>
 * @method array getTagIds() 获取<p>安全中心标签ID列表（Scope=0时与Quuids为或关系）</p>
 * @method void setTagIds(array $TagIds) 设置<p>安全中心标签ID列表（Scope=0时与Quuids为或关系）</p>
 */
class ModifyRiskLoginDetectConfigEDRRequest extends AbstractModel
{
    /**
     * @var integer <p>海外IP登录开关：0-关 1-开</p>
     */
    public $OverseasIPEnable;

    /**
     * @var integer <p>海外IP登录告警等级：0高危，1提示，2中危，3低危 </p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
     */
    public $OverseasIPLevel;

    /**
     * @var integer <p>IP非常用登录地开关：0-关 1-开</p>
     */
    public $UnusualAreaEnable;

    /**
     * @var integer <p>IP非常用登录地告警等级：0高危，1提示，2中危，3低危 </p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
     */
    public $UnusualAreaLevel;

    /**
     * @var integer <p>非工作时间登录开关：0-关 1-开</p>
     */
    public $OffWorkTimeEnable;

    /**
     * @var integer <p>非工作时间登录告警等级：0高危，1提示，2中危，3低危 </p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
     */
    public $OffWorkTimeLevel;

    /**
     * @var string <p>合法工作时段起，格式HH:MM，如08:00</p>
     */
    public $WorkTimeStart;

    /**
     * @var string <p>合法工作时段止，格式HH:MM，如18:00</p>
     */
    public $WorkTimeEnd;

    /**
     * @var integer <p>登录基线自动学习开关：0-关 1-开</p>
     */
    public $AutoLearnEnable;

    /**
     * @var integer <p>生效资产范围：0-指定主机（Quuids或TagIds命中） 1-全部主机；Scope=0时Quuids与TagIds不可同时为空</p>
     */
    public $Scope;

    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @var string <p>生效星期，逗号分隔1-7（1=周一），不允许重复或空白项；留空表示全部</p>
     */
    public $WorkDays;

    /**
     * @var array <p>自选主机QUUID列表（Scope=0时有效）</p>
     */
    public $Quuids;

    /**
     * @var array <p>剔除主机QUUID列表，优先级最高，对所有Scope生效</p>
     */
    public $ExcludeQuuids;

    /**
     * @var array <p>安全中心标签ID列表（Scope=0时与Quuids为或关系）</p>
     */
    public $TagIds;

    /**
     * @param integer $OverseasIPEnable <p>海外IP登录开关：0-关 1-开</p>
     * @param integer $OverseasIPLevel <p>海外IP登录告警等级：0高危，1提示，2中危，3低危 </p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
     * @param integer $UnusualAreaEnable <p>IP非常用登录地开关：0-关 1-开</p>
     * @param integer $UnusualAreaLevel <p>IP非常用登录地告警等级：0高危，1提示，2中危，3低危 </p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
     * @param integer $OffWorkTimeEnable <p>非工作时间登录开关：0-关 1-开</p>
     * @param integer $OffWorkTimeLevel <p>非工作时间登录告警等级：0高危，1提示，2中危，3低危 </p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
     * @param string $WorkTimeStart <p>合法工作时段起，格式HH:MM，如08:00</p>
     * @param string $WorkTimeEnd <p>合法工作时段止，格式HH:MM，如18:00</p>
     * @param integer $AutoLearnEnable <p>登录基线自动学习开关：0-关 1-开</p>
     * @param integer $Scope <p>生效资产范围：0-指定主机（Quuids或TagIds命中） 1-全部主机；Scope=0时Quuids与TagIds不可同时为空</p>
     * @param array $MemberId <p>集团账号的成员id</p>
     * @param string $WorkDays <p>生效星期，逗号分隔1-7（1=周一），不允许重复或空白项；留空表示全部</p>
     * @param array $Quuids <p>自选主机QUUID列表（Scope=0时有效）</p>
     * @param array $ExcludeQuuids <p>剔除主机QUUID列表，优先级最高，对所有Scope生效</p>
     * @param array $TagIds <p>安全中心标签ID列表（Scope=0时与Quuids为或关系）</p>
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
        if (array_key_exists("OverseasIPEnable",$param) and $param["OverseasIPEnable"] !== null) {
            $this->OverseasIPEnable = $param["OverseasIPEnable"];
        }

        if (array_key_exists("OverseasIPLevel",$param) and $param["OverseasIPLevel"] !== null) {
            $this->OverseasIPLevel = $param["OverseasIPLevel"];
        }

        if (array_key_exists("UnusualAreaEnable",$param) and $param["UnusualAreaEnable"] !== null) {
            $this->UnusualAreaEnable = $param["UnusualAreaEnable"];
        }

        if (array_key_exists("UnusualAreaLevel",$param) and $param["UnusualAreaLevel"] !== null) {
            $this->UnusualAreaLevel = $param["UnusualAreaLevel"];
        }

        if (array_key_exists("OffWorkTimeEnable",$param) and $param["OffWorkTimeEnable"] !== null) {
            $this->OffWorkTimeEnable = $param["OffWorkTimeEnable"];
        }

        if (array_key_exists("OffWorkTimeLevel",$param) and $param["OffWorkTimeLevel"] !== null) {
            $this->OffWorkTimeLevel = $param["OffWorkTimeLevel"];
        }

        if (array_key_exists("WorkTimeStart",$param) and $param["WorkTimeStart"] !== null) {
            $this->WorkTimeStart = $param["WorkTimeStart"];
        }

        if (array_key_exists("WorkTimeEnd",$param) and $param["WorkTimeEnd"] !== null) {
            $this->WorkTimeEnd = $param["WorkTimeEnd"];
        }

        if (array_key_exists("AutoLearnEnable",$param) and $param["AutoLearnEnable"] !== null) {
            $this->AutoLearnEnable = $param["AutoLearnEnable"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("WorkDays",$param) and $param["WorkDays"] !== null) {
            $this->WorkDays = $param["WorkDays"];
        }

        if (array_key_exists("Quuids",$param) and $param["Quuids"] !== null) {
            $this->Quuids = $param["Quuids"];
        }

        if (array_key_exists("ExcludeQuuids",$param) and $param["ExcludeQuuids"] !== null) {
            $this->ExcludeQuuids = $param["ExcludeQuuids"];
        }

        if (array_key_exists("TagIds",$param) and $param["TagIds"] !== null) {
            $this->TagIds = $param["TagIds"];
        }
    }
}
