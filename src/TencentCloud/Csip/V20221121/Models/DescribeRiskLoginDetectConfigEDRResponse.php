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
 * DescribeRiskLoginDetectConfigEDR返回参数结构体
 *
 * @method integer getOverseasIPEnable() 获取<p>海外IP登录开关：0-关 1-开</p>
 * @method void setOverseasIPEnable(integer $OverseasIPEnable) 设置<p>海外IP登录开关：0-关 1-开</p>
 * @method integer getOverseasIPLevel() 获取<p>海外IP登录告警等级：0高危，1提示，2中危，3低危</p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
 * @method void setOverseasIPLevel(integer $OverseasIPLevel) 设置<p>海外IP登录告警等级：0高危，1提示，2中危，3低危</p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
 * @method integer getUnusualAreaEnable() 获取<p>IP非常用登录地开关：0-关 1-开</p>
 * @method void setUnusualAreaEnable(integer $UnusualAreaEnable) 设置<p>IP非常用登录地开关：0-关 1-开</p>
 * @method integer getUnusualAreaLevel() 获取<p>IP非常用登录地告警等级：0高危，1提示，2中危，3低危</p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
 * @method void setUnusualAreaLevel(integer $UnusualAreaLevel) 设置<p>IP非常用登录地告警等级：0高危，1提示，2中危，3低危</p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
 * @method integer getOffWorkTimeEnable() 获取<p>非工作时间登录开关：0-关 1-开</p>
 * @method void setOffWorkTimeEnable(integer $OffWorkTimeEnable) 设置<p>非工作时间登录开关：0-关 1-开</p>
 * @method integer getOffWorkTimeLevel() 获取<p>非工作时间登录告警等级：0高危，1提示，2中危，3低危</p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
 * @method void setOffWorkTimeLevel(integer $OffWorkTimeLevel) 设置<p>非工作时间登录告警等级：0高危，1提示，2中危，3低危</p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
 * @method string getWorkTimeStart() 获取<p>合法工作时段起，HH:MM（00:00-23:59）</p>
 * @method void setWorkTimeStart(string $WorkTimeStart) 设置<p>合法工作时段起，HH:MM（00:00-23:59）</p>
 * @method string getWorkTimeEnd() 获取<p>合法工作时段止，HH:MM（00:00-23:59）</p>
 * @method void setWorkTimeEnd(string $WorkTimeEnd) 设置<p>合法工作时段止，HH:MM（00:00-23:59）</p>
 * @method string getWorkDays() 获取<p>生效星期，逗号分隔1-7（1=周一），空串表示全部</p>
 * @method void setWorkDays(string $WorkDays) 设置<p>生效星期，逗号分隔1-7（1=周一），空串表示全部</p>
 * @method integer getAutoLearnEnable() 获取<p>登录基线自动学习开关：0-关 1-开</p>
 * @method void setAutoLearnEnable(integer $AutoLearnEnable) 设置<p>登录基线自动学习开关：0-关 1-开</p>
 * @method integer getScope() 获取<p>生效资产范围：0-指定主机（Quuids或TagIds命中） 1-全部主机</p>
 * @method void setScope(integer $Scope) 设置<p>生效资产范围：0-指定主机（Quuids或TagIds命中） 1-全部主机</p>
 * @method array getQuuids() 获取<p>自选主机QUUID列表（Scope=0时有效）</p>
 * @method void setQuuids(array $Quuids) 设置<p>自选主机QUUID列表（Scope=0时有效）</p>
 * @method array getExcludeQuuids() 获取<p>剔除主机QUUID列表，优先级最高，对所有Scope生效</p>
 * @method void setExcludeQuuids(array $ExcludeQuuids) 设置<p>剔除主机QUUID列表，优先级最高，对所有Scope生效</p>
 * @method array getTagIds() 获取<p>安全中心标签ID列表（Scope=0时与Quuids为或关系）</p>
 * @method void setTagIds(array $TagIds) 设置<p>安全中心标签ID列表（Scope=0时与Quuids为或关系）</p>
 * @method boolean getIsDefault() 获取<p>true表示该租户无配置记录，本响应为按付费等级构造的默认配置（未落库）；false表示库中已保存的配置</p>
 * @method void setIsDefault(boolean $IsDefault) 设置<p>true表示该租户无配置记录，本响应为按付费等级构造的默认配置（未落库）；false表示库中已保存的配置</p>
 * @method string getModifyTime() 获取<p>最近修改时间（YYYY-MM-DD HH:MM:SS），IsDefault=true时为空串</p>
 * @method void setModifyTime(string $ModifyTime) 设置<p>最近修改时间（YYYY-MM-DD HH:MM:SS），IsDefault=true时为空串</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeRiskLoginDetectConfigEDRResponse extends AbstractModel
{
    /**
     * @var integer <p>海外IP登录开关：0-关 1-开</p>
     */
    public $OverseasIPEnable;

    /**
     * @var integer <p>海外IP登录告警等级：0高危，1提示，2中危，3低危</p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
     */
    public $OverseasIPLevel;

    /**
     * @var integer <p>IP非常用登录地开关：0-关 1-开</p>
     */
    public $UnusualAreaEnable;

    /**
     * @var integer <p>IP非常用登录地告警等级：0高危，1提示，2中危，3低危</p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
     */
    public $UnusualAreaLevel;

    /**
     * @var integer <p>非工作时间登录开关：0-关 1-开</p>
     */
    public $OffWorkTimeEnable;

    /**
     * @var integer <p>非工作时间登录告警等级：0高危，1提示，2中危，3低危</p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
     */
    public $OffWorkTimeLevel;

    /**
     * @var string <p>合法工作时段起，HH:MM（00:00-23:59）</p>
     */
    public $WorkTimeStart;

    /**
     * @var string <p>合法工作时段止，HH:MM（00:00-23:59）</p>
     */
    public $WorkTimeEnd;

    /**
     * @var string <p>生效星期，逗号分隔1-7（1=周一），空串表示全部</p>
     */
    public $WorkDays;

    /**
     * @var integer <p>登录基线自动学习开关：0-关 1-开</p>
     */
    public $AutoLearnEnable;

    /**
     * @var integer <p>生效资产范围：0-指定主机（Quuids或TagIds命中） 1-全部主机</p>
     */
    public $Scope;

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
     * @var boolean <p>true表示该租户无配置记录，本响应为按付费等级构造的默认配置（未落库）；false表示库中已保存的配置</p>
     */
    public $IsDefault;

    /**
     * @var string <p>最近修改时间（YYYY-MM-DD HH:MM:SS），IsDefault=true时为空串</p>
     */
    public $ModifyTime;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $OverseasIPEnable <p>海外IP登录开关：0-关 1-开</p>
     * @param integer $OverseasIPLevel <p>海外IP登录告警等级：0高危，1提示，2中危，3低危</p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
     * @param integer $UnusualAreaEnable <p>IP非常用登录地开关：0-关 1-开</p>
     * @param integer $UnusualAreaLevel <p>IP非常用登录地告警等级：0高危，1提示，2中危，3低危</p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
     * @param integer $OffWorkTimeEnable <p>非工作时间登录开关：0-关 1-开</p>
     * @param integer $OffWorkTimeLevel <p>非工作时间登录告警等级：0高危，1提示，2中危，3低危</p><p>枚举值：</p><ul><li>0： 高危</li><li>1： 提示</li><li>2： 中危</li><li>3： 低危</li></ul>
     * @param string $WorkTimeStart <p>合法工作时段起，HH:MM（00:00-23:59）</p>
     * @param string $WorkTimeEnd <p>合法工作时段止，HH:MM（00:00-23:59）</p>
     * @param string $WorkDays <p>生效星期，逗号分隔1-7（1=周一），空串表示全部</p>
     * @param integer $AutoLearnEnable <p>登录基线自动学习开关：0-关 1-开</p>
     * @param integer $Scope <p>生效资产范围：0-指定主机（Quuids或TagIds命中） 1-全部主机</p>
     * @param array $Quuids <p>自选主机QUUID列表（Scope=0时有效）</p>
     * @param array $ExcludeQuuids <p>剔除主机QUUID列表，优先级最高，对所有Scope生效</p>
     * @param array $TagIds <p>安全中心标签ID列表（Scope=0时与Quuids为或关系）</p>
     * @param boolean $IsDefault <p>true表示该租户无配置记录，本响应为按付费等级构造的默认配置（未落库）；false表示库中已保存的配置</p>
     * @param string $ModifyTime <p>最近修改时间（YYYY-MM-DD HH:MM:SS），IsDefault=true时为空串</p>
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

        if (array_key_exists("WorkDays",$param) and $param["WorkDays"] !== null) {
            $this->WorkDays = $param["WorkDays"];
        }

        if (array_key_exists("AutoLearnEnable",$param) and $param["AutoLearnEnable"] !== null) {
            $this->AutoLearnEnable = $param["AutoLearnEnable"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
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

        if (array_key_exists("IsDefault",$param) and $param["IsDefault"] !== null) {
            $this->IsDefault = $param["IsDefault"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
