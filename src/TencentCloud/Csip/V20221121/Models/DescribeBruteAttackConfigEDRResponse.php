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
 * DescribeBruteAttackConfigEDR返回参数结构体
 *
 * @method array getRules() 获取<p>自定义规则（判定规则）当前生效档位，1-5条；IsDefault=true时为默认规则集的展示子集（默认3条）</p>
 * @method void setRules(array $Rules) 设置<p>自定义规则（判定规则）当前生效档位，1-5条；IsDefault=true时为默认规则集的展示子集（默认3条）</p>
 * @method integer getBanByRule() 获取<p>自定义规则阻断开关：0-关 1-开</p>
 * @method void setBanByRule(integer $BanByRule) 设置<p>自定义规则阻断开关：0-关 1-开</p>
 * @method integer getBanBlackIp() 获取<p>内置黑IP阻断开关：0-关 1-开</p>
 * @method void setBanBlackIp(integer $BanBlackIp) 设置<p>内置黑IP阻断开关：0-关 1-开</p>
 * @method integer getBanVulIp() 获取<p>内置漏洞IP阻断开关：0-关 1-开</p>
 * @method void setBanVulIp(integer $BanVulIp) 设置<p>内置漏洞IP阻断开关：0-关 1-开</p>
 * @method integer getBanTtl() 获取<p>阻断时长，单位秒；IsDefault=true时为默认值3600</p>
 * @method void setBanTtl(integer $BanTtl) 设置<p>阻断时长，单位秒；IsDefault=true时为默认值3600</p>
 * @method integer getCustomScope() 获取<p>自定义规则生效资产范围：0-指定主机（CustomQuuids或CustomTagIds命中） 1-全部主机</p>
 * @method void setCustomScope(integer $CustomScope) 设置<p>自定义规则生效资产范围：0-指定主机（CustomQuuids或CustomTagIds命中） 1-全部主机</p>
 * @method array getCustomQuuids() 获取<p>自定义规则-自选主机QUUID列表（CustomScope=0时有效）</p>
 * @method void setCustomQuuids(array $CustomQuuids) 设置<p>自定义规则-自选主机QUUID列表（CustomScope=0时有效）</p>
 * @method array getCustomExcludeQuuids() 获取<p>自定义规则-剔除主机QUUID列表，优先级最高，对所有CustomScope生效</p>
 * @method void setCustomExcludeQuuids(array $CustomExcludeQuuids) 设置<p>自定义规则-剔除主机QUUID列表，优先级最高，对所有CustomScope生效</p>
 * @method array getCustomTagIds() 获取<p>自定义规则-安全中心标签ID列表（CustomScope=0时与CustomQuuids为或关系）</p>
 * @method void setCustomTagIds(array $CustomTagIds) 设置<p>自定义规则-安全中心标签ID列表（CustomScope=0时与CustomQuuids为或关系）</p>
 * @method integer getSystemScope() 获取<p>内置规则生效资产范围：0-指定主机（SystemQuuids或SystemTagIds命中） 1-全部主机</p>
 * @method void setSystemScope(integer $SystemScope) 设置<p>内置规则生效资产范围：0-指定主机（SystemQuuids或SystemTagIds命中） 1-全部主机</p>
 * @method array getSystemQuuids() 获取<p>内置规则-自选主机QUUID列表（SystemScope=0时有效）</p>
 * @method void setSystemQuuids(array $SystemQuuids) 设置<p>内置规则-自选主机QUUID列表（SystemScope=0时有效）</p>
 * @method array getSystemExcludeQuuids() 获取<p>内置规则-剔除主机QUUID列表，优先级最高，对所有SystemScope生效</p>
 * @method void setSystemExcludeQuuids(array $SystemExcludeQuuids) 设置<p>内置规则-剔除主机QUUID列表，优先级最高，对所有SystemScope生效</p>
 * @method array getSystemTagIds() 获取<p>内置规则-安全中心标签ID列表（SystemScope=0时与SystemQuuids为或关系）</p>
 * @method void setSystemTagIds(array $SystemTagIds) 设置<p>内置规则-安全中心标签ID列表（SystemScope=0时与SystemQuuids为或关系）</p>
 * @method boolean getIsDefault() 获取<p>true表示该租户从未保存过判定规则，Rules与BanTtl为默认值（未落库）；false表示库中已保存的配置</p>
 * @method void setIsDefault(boolean $IsDefault) 设置<p>true表示该租户从未保存过判定规则，Rules与BanTtl为默认值（未落库）；false表示库中已保存的配置</p>
 * @method string getModifyTime() 获取<p>最近修改时间（YYYY-MM-DD HH:MM:SS），IsDefault=true时为空串</p>
 * @method void setModifyTime(string $ModifyTime) 设置<p>最近修改时间（YYYY-MM-DD HH:MM:SS），IsDefault=true时为空串</p>
 * @method integer getOpenSmartMode() 获取<p>是否开启智能过白</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
 * @method void setOpenSmartMode(integer $OpenSmartMode) 设置<p>是否开启智能过白</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeBruteAttackConfigEDRResponse extends AbstractModel
{
    /**
     * @var array <p>自定义规则（判定规则）当前生效档位，1-5条；IsDefault=true时为默认规则集的展示子集（默认3条）</p>
     */
    public $Rules;

    /**
     * @var integer <p>自定义规则阻断开关：0-关 1-开</p>
     */
    public $BanByRule;

    /**
     * @var integer <p>内置黑IP阻断开关：0-关 1-开</p>
     */
    public $BanBlackIp;

    /**
     * @var integer <p>内置漏洞IP阻断开关：0-关 1-开</p>
     */
    public $BanVulIp;

    /**
     * @var integer <p>阻断时长，单位秒；IsDefault=true时为默认值3600</p>
     */
    public $BanTtl;

    /**
     * @var integer <p>自定义规则生效资产范围：0-指定主机（CustomQuuids或CustomTagIds命中） 1-全部主机</p>
     */
    public $CustomScope;

    /**
     * @var array <p>自定义规则-自选主机QUUID列表（CustomScope=0时有效）</p>
     */
    public $CustomQuuids;

    /**
     * @var array <p>自定义规则-剔除主机QUUID列表，优先级最高，对所有CustomScope生效</p>
     */
    public $CustomExcludeQuuids;

    /**
     * @var array <p>自定义规则-安全中心标签ID列表（CustomScope=0时与CustomQuuids为或关系）</p>
     */
    public $CustomTagIds;

    /**
     * @var integer <p>内置规则生效资产范围：0-指定主机（SystemQuuids或SystemTagIds命中） 1-全部主机</p>
     */
    public $SystemScope;

    /**
     * @var array <p>内置规则-自选主机QUUID列表（SystemScope=0时有效）</p>
     */
    public $SystemQuuids;

    /**
     * @var array <p>内置规则-剔除主机QUUID列表，优先级最高，对所有SystemScope生效</p>
     */
    public $SystemExcludeQuuids;

    /**
     * @var array <p>内置规则-安全中心标签ID列表（SystemScope=0时与SystemQuuids为或关系）</p>
     */
    public $SystemTagIds;

    /**
     * @var boolean <p>true表示该租户从未保存过判定规则，Rules与BanTtl为默认值（未落库）；false表示库中已保存的配置</p>
     */
    public $IsDefault;

    /**
     * @var string <p>最近修改时间（YYYY-MM-DD HH:MM:SS），IsDefault=true时为空串</p>
     */
    public $ModifyTime;

    /**
     * @var integer <p>是否开启智能过白</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
     */
    public $OpenSmartMode;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $Rules <p>自定义规则（判定规则）当前生效档位，1-5条；IsDefault=true时为默认规则集的展示子集（默认3条）</p>
     * @param integer $BanByRule <p>自定义规则阻断开关：0-关 1-开</p>
     * @param integer $BanBlackIp <p>内置黑IP阻断开关：0-关 1-开</p>
     * @param integer $BanVulIp <p>内置漏洞IP阻断开关：0-关 1-开</p>
     * @param integer $BanTtl <p>阻断时长，单位秒；IsDefault=true时为默认值3600</p>
     * @param integer $CustomScope <p>自定义规则生效资产范围：0-指定主机（CustomQuuids或CustomTagIds命中） 1-全部主机</p>
     * @param array $CustomQuuids <p>自定义规则-自选主机QUUID列表（CustomScope=0时有效）</p>
     * @param array $CustomExcludeQuuids <p>自定义规则-剔除主机QUUID列表，优先级最高，对所有CustomScope生效</p>
     * @param array $CustomTagIds <p>自定义规则-安全中心标签ID列表（CustomScope=0时与CustomQuuids为或关系）</p>
     * @param integer $SystemScope <p>内置规则生效资产范围：0-指定主机（SystemQuuids或SystemTagIds命中） 1-全部主机</p>
     * @param array $SystemQuuids <p>内置规则-自选主机QUUID列表（SystemScope=0时有效）</p>
     * @param array $SystemExcludeQuuids <p>内置规则-剔除主机QUUID列表，优先级最高，对所有SystemScope生效</p>
     * @param array $SystemTagIds <p>内置规则-安全中心标签ID列表（SystemScope=0时与SystemQuuids为或关系）</p>
     * @param boolean $IsDefault <p>true表示该租户从未保存过判定规则，Rules与BanTtl为默认值（未落库）；false表示库中已保存的配置</p>
     * @param string $ModifyTime <p>最近修改时间（YYYY-MM-DD HH:MM:SS），IsDefault=true时为空串</p>
     * @param integer $OpenSmartMode <p>是否开启智能过白</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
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
        if (array_key_exists("Rules",$param) and $param["Rules"] !== null) {
            $this->Rules = [];
            foreach ($param["Rules"] as $key => $value){
                $obj = new BruteAttackConfigRuleEDR();
                $obj->deserialize($value);
                array_push($this->Rules, $obj);
            }
        }

        if (array_key_exists("BanByRule",$param) and $param["BanByRule"] !== null) {
            $this->BanByRule = $param["BanByRule"];
        }

        if (array_key_exists("BanBlackIp",$param) and $param["BanBlackIp"] !== null) {
            $this->BanBlackIp = $param["BanBlackIp"];
        }

        if (array_key_exists("BanVulIp",$param) and $param["BanVulIp"] !== null) {
            $this->BanVulIp = $param["BanVulIp"];
        }

        if (array_key_exists("BanTtl",$param) and $param["BanTtl"] !== null) {
            $this->BanTtl = $param["BanTtl"];
        }

        if (array_key_exists("CustomScope",$param) and $param["CustomScope"] !== null) {
            $this->CustomScope = $param["CustomScope"];
        }

        if (array_key_exists("CustomQuuids",$param) and $param["CustomQuuids"] !== null) {
            $this->CustomQuuids = $param["CustomQuuids"];
        }

        if (array_key_exists("CustomExcludeQuuids",$param) and $param["CustomExcludeQuuids"] !== null) {
            $this->CustomExcludeQuuids = $param["CustomExcludeQuuids"];
        }

        if (array_key_exists("CustomTagIds",$param) and $param["CustomTagIds"] !== null) {
            $this->CustomTagIds = $param["CustomTagIds"];
        }

        if (array_key_exists("SystemScope",$param) and $param["SystemScope"] !== null) {
            $this->SystemScope = $param["SystemScope"];
        }

        if (array_key_exists("SystemQuuids",$param) and $param["SystemQuuids"] !== null) {
            $this->SystemQuuids = $param["SystemQuuids"];
        }

        if (array_key_exists("SystemExcludeQuuids",$param) and $param["SystemExcludeQuuids"] !== null) {
            $this->SystemExcludeQuuids = $param["SystemExcludeQuuids"];
        }

        if (array_key_exists("SystemTagIds",$param) and $param["SystemTagIds"] !== null) {
            $this->SystemTagIds = $param["SystemTagIds"];
        }

        if (array_key_exists("IsDefault",$param) and $param["IsDefault"] !== null) {
            $this->IsDefault = $param["IsDefault"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("OpenSmartMode",$param) and $param["OpenSmartMode"] !== null) {
            $this->OpenSmartMode = $param["OpenSmartMode"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
