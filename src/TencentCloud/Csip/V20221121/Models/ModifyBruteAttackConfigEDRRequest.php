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
 * ModifyBruteAttackConfigEDR请求参数结构体
 *
 * @method array getRules() 获取<p>自定义规则（判定规则）档位，1-5条；每条TimeRange取值1、5、10、15、20、30、60且不允许重复，LoginFailTimes大于0；按5档全量覆盖，未使用档位置0</p>
 * @method void setRules(array $Rules) 设置<p>自定义规则（判定规则）档位，1-5条；每条TimeRange取值1、5、10、15、20、30、60且不允许重复，LoginFailTimes大于0；按5档全量覆盖，未使用档位置0</p>
 * @method integer getBanByRule() 获取<p>自定义规则阻断开关：0-关 1-开</p>
 * @method void setBanByRule(integer $BanByRule) 设置<p>自定义规则阻断开关：0-关 1-开</p>
 * @method integer getBanBlackIp() 获取<p>内置黑IP阻断开关：0-关 1-开</p>
 * @method void setBanBlackIp(integer $BanBlackIp) 设置<p>内置黑IP阻断开关：0-关 1-开</p>
 * @method integer getBanVulIp() 获取<p>内置漏洞IP阻断开关：0-关 1-开</p>
 * @method void setBanVulIp(integer $BanVulIp) 设置<p>内置漏洞IP阻断开关：0-关 1-开</p>
 * @method integer getBanTtl() 获取<p>阻断时长，单位秒，最小300</p>
 * @method void setBanTtl(integer $BanTtl) 设置<p>阻断时长，单位秒，最小300</p>
 * @method integer getCustomScope() 获取<p>自定义规则生效资产范围：0-指定主机 1-全部主机；为0时CustomQuuids与CustomTagIds不可同时为空</p>
 * @method void setCustomScope(integer $CustomScope) 设置<p>自定义规则生效资产范围：0-指定主机 1-全部主机；为0时CustomQuuids与CustomTagIds不可同时为空</p>
 * @method integer getSystemScope() 获取<p>内置规则生效资产范围：0-指定主机 1-全部主机；为0时SystemQuuids与SystemTagIds不可同时为空</p>
 * @method void setSystemScope(integer $SystemScope) 设置<p>内置规则生效资产范围：0-指定主机 1-全部主机；为0时SystemQuuids与SystemTagIds不可同时为空</p>
 * @method integer getOpenSmartMode() 获取<p>是否打开智能过白</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
 * @method void setOpenSmartMode(integer $OpenSmartMode) 设置<p>是否打开智能过白</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 * @method array getCustomQuuids() 获取<p>自定义规则-自选主机QUUID列表（CustomScope=0时有效）</p>
 * @method void setCustomQuuids(array $CustomQuuids) 设置<p>自定义规则-自选主机QUUID列表（CustomScope=0时有效）</p>
 * @method array getCustomExcludeQuuids() 获取<p>自定义规则-剔除主机QUUID列表，优先级最高，对所有CustomScope生效</p>
 * @method void setCustomExcludeQuuids(array $CustomExcludeQuuids) 设置<p>自定义规则-剔除主机QUUID列表，优先级最高，对所有CustomScope生效</p>
 * @method array getCustomTagIds() 获取<p>自定义规则-安全中心标签ID列表（CustomScope=0时与CustomQuuids为或关系）</p>
 * @method void setCustomTagIds(array $CustomTagIds) 设置<p>自定义规则-安全中心标签ID列表（CustomScope=0时与CustomQuuids为或关系）</p>
 * @method array getSystemQuuids() 获取<p>内置规则-自选主机QUUID列表（SystemScope=0时有效）</p>
 * @method void setSystemQuuids(array $SystemQuuids) 设置<p>内置规则-自选主机QUUID列表（SystemScope=0时有效）</p>
 * @method array getSystemExcludeQuuids() 获取<p>内置规则-剔除主机QUUID列表，优先级最高，对所有SystemScope生效</p>
 * @method void setSystemExcludeQuuids(array $SystemExcludeQuuids) 设置<p>内置规则-剔除主机QUUID列表，优先级最高，对所有SystemScope生效</p>
 * @method array getSystemTagIds() 获取<p>内置规则-安全中心标签ID列表（SystemScope=0时与SystemQuuids为或关系）</p>
 * @method void setSystemTagIds(array $SystemTagIds) 设置<p>内置规则-安全中心标签ID列表（SystemScope=0时与SystemQuuids为或关系）</p>
 */
class ModifyBruteAttackConfigEDRRequest extends AbstractModel
{
    /**
     * @var array <p>自定义规则（判定规则）档位，1-5条；每条TimeRange取值1、5、10、15、20、30、60且不允许重复，LoginFailTimes大于0；按5档全量覆盖，未使用档位置0</p>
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
     * @var integer <p>阻断时长，单位秒，最小300</p>
     */
    public $BanTtl;

    /**
     * @var integer <p>自定义规则生效资产范围：0-指定主机 1-全部主机；为0时CustomQuuids与CustomTagIds不可同时为空</p>
     */
    public $CustomScope;

    /**
     * @var integer <p>内置规则生效资产范围：0-指定主机 1-全部主机；为0时SystemQuuids与SystemTagIds不可同时为空</p>
     */
    public $SystemScope;

    /**
     * @var integer <p>是否打开智能过白</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
     */
    public $OpenSmartMode;

    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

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
     * @param array $Rules <p>自定义规则（判定规则）档位，1-5条；每条TimeRange取值1、5、10、15、20、30、60且不允许重复，LoginFailTimes大于0；按5档全量覆盖，未使用档位置0</p>
     * @param integer $BanByRule <p>自定义规则阻断开关：0-关 1-开</p>
     * @param integer $BanBlackIp <p>内置黑IP阻断开关：0-关 1-开</p>
     * @param integer $BanVulIp <p>内置漏洞IP阻断开关：0-关 1-开</p>
     * @param integer $BanTtl <p>阻断时长，单位秒，最小300</p>
     * @param integer $CustomScope <p>自定义规则生效资产范围：0-指定主机 1-全部主机；为0时CustomQuuids与CustomTagIds不可同时为空</p>
     * @param integer $SystemScope <p>内置规则生效资产范围：0-指定主机 1-全部主机；为0时SystemQuuids与SystemTagIds不可同时为空</p>
     * @param integer $OpenSmartMode <p>是否打开智能过白</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
     * @param array $MemberId <p>集团账号的成员id</p>
     * @param array $CustomQuuids <p>自定义规则-自选主机QUUID列表（CustomScope=0时有效）</p>
     * @param array $CustomExcludeQuuids <p>自定义规则-剔除主机QUUID列表，优先级最高，对所有CustomScope生效</p>
     * @param array $CustomTagIds <p>自定义规则-安全中心标签ID列表（CustomScope=0时与CustomQuuids为或关系）</p>
     * @param array $SystemQuuids <p>内置规则-自选主机QUUID列表（SystemScope=0时有效）</p>
     * @param array $SystemExcludeQuuids <p>内置规则-剔除主机QUUID列表，优先级最高，对所有SystemScope生效</p>
     * @param array $SystemTagIds <p>内置规则-安全中心标签ID列表（SystemScope=0时与SystemQuuids为或关系）</p>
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
                $obj = new BruteAttackConfigRuleEDRInput();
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

        if (array_key_exists("SystemScope",$param) and $param["SystemScope"] !== null) {
            $this->SystemScope = $param["SystemScope"];
        }

        if (array_key_exists("OpenSmartMode",$param) and $param["OpenSmartMode"] !== null) {
            $this->OpenSmartMode = $param["OpenSmartMode"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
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

        if (array_key_exists("SystemQuuids",$param) and $param["SystemQuuids"] !== null) {
            $this->SystemQuuids = $param["SystemQuuids"];
        }

        if (array_key_exists("SystemExcludeQuuids",$param) and $param["SystemExcludeQuuids"] !== null) {
            $this->SystemExcludeQuuids = $param["SystemExcludeQuuids"];
        }

        if (array_key_exists("SystemTagIds",$param) and $param["SystemTagIds"] !== null) {
            $this->SystemTagIds = $param["SystemTagIds"];
        }
    }
}
