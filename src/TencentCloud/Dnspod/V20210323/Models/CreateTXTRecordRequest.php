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
namespace TencentCloud\Dnspod\V20210323\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateTXTRecord请求参数结构体
 *
 * @method string getDomain() 获取<p>域名</p>
 * @method void setDomain(string $Domain) 设置<p>域名</p>
 * @method string getRecordLine() 获取<p>记录线路</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/56167">DescribeRecordLineList</a></p>
 * @method void setRecordLine(string $RecordLine) 设置<p>记录线路</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/56167">DescribeRecordLineList</a></p>
 * @method string getValue() 获取<p>记录值，如 TXT：v=spf1 a mx ~all，IP : 200.200.200.200， CNAME : cname.dnspod.com.， MX : mail.dnspod.com.。</p>
 * @method void setValue(string $Value) 设置<p>记录值，如 TXT：v=spf1 a mx ~all，IP : 200.200.200.200， CNAME : cname.dnspod.com.， MX : mail.dnspod.com.。</p>
 * @method integer getDomainId() 获取<p>域名 ID 。参数 DomainId 优先级比参数 Domain 高，如果传递参数 DomainId 将忽略参数 Domain 。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/56172">DescribeDomainList</a></p>
 * @method void setDomainId(integer $DomainId) 设置<p>域名 ID 。参数 DomainId 优先级比参数 Domain 高，如果传递参数 DomainId 将忽略参数 Domain 。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/56172">DescribeDomainList</a></p>
 * @method string getSubDomain() 获取<p>主机记录，如 www，如果不传，默认为 @。</p>
 * @method void setSubDomain(string $SubDomain) 设置<p>主机记录，如 www，如果不传，默认为 @。</p>
 * @method string getRecordLineId() 获取<p>线路的 ID，比如：10=1。参数RecordLineId优先级高于RecordLine，如果同时传递二者，优先使用RecordLineId参数。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/56167">DescribeRecordLineList</a></p>
 * @method void setRecordLineId(string $RecordLineId) 设置<p>线路的 ID，比如：10=1。参数RecordLineId优先级高于RecordLine，如果同时传递二者，优先使用RecordLineId参数。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/56167">DescribeRecordLineList</a></p>
 * @method integer getTTL() 获取<p>TTL，范围1-604800（单位：秒），不同套餐域名最小值不同。</p>
 * @method void setTTL(integer $TTL) 设置<p>TTL，范围1-604800（单位：秒），不同套餐域名最小值不同。</p>
 * @method string getStatus() 获取<p>记录初始状态，取值范围为 ENABLE 和 DISABLE 。默认为 ENABLE ，如果传入 DISABLE，解析不会生效，也不会验证负载均衡的限制。</p>
 * @method void setStatus(string $Status) 设置<p>记录初始状态，取值范围为 ENABLE 和 DISABLE 。默认为 ENABLE ，如果传入 DISABLE，解析不会生效，也不会验证负载均衡的限制。</p>
 * @method string getRemark() 获取<p>备注</p>
 * @method void setRemark(string $Remark) 设置<p>备注</p>
 * @method integer getGroupId() 获取<p>记录分组 Id。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/83225">DescribeRecordGroupList</a></p>
 * @method void setGroupId(integer $GroupId) 设置<p>记录分组 Id。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/83225">DescribeRecordGroupList</a></p>
 */
class CreateTXTRecordRequest extends AbstractModel
{
    /**
     * @var string <p>域名</p>
     */
    public $Domain;

    /**
     * @var string <p>记录线路</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/56167">DescribeRecordLineList</a></p>
     */
    public $RecordLine;

    /**
     * @var string <p>记录值，如 TXT：v=spf1 a mx ~all，IP : 200.200.200.200， CNAME : cname.dnspod.com.， MX : mail.dnspod.com.。</p>
     */
    public $Value;

    /**
     * @var integer <p>域名 ID 。参数 DomainId 优先级比参数 Domain 高，如果传递参数 DomainId 将忽略参数 Domain 。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/56172">DescribeDomainList</a></p>
     */
    public $DomainId;

    /**
     * @var string <p>主机记录，如 www，如果不传，默认为 @。</p>
     */
    public $SubDomain;

    /**
     * @var string <p>线路的 ID，比如：10=1。参数RecordLineId优先级高于RecordLine，如果同时传递二者，优先使用RecordLineId参数。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/56167">DescribeRecordLineList</a></p>
     */
    public $RecordLineId;

    /**
     * @var integer <p>TTL，范围1-604800（单位：秒），不同套餐域名最小值不同。</p>
     */
    public $TTL;

    /**
     * @var string <p>记录初始状态，取值范围为 ENABLE 和 DISABLE 。默认为 ENABLE ，如果传入 DISABLE，解析不会生效，也不会验证负载均衡的限制。</p>
     */
    public $Status;

    /**
     * @var string <p>备注</p>
     */
    public $Remark;

    /**
     * @var integer <p>记录分组 Id。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/83225">DescribeRecordGroupList</a></p>
     */
    public $GroupId;

    /**
     * @param string $Domain <p>域名</p>
     * @param string $RecordLine <p>记录线路</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/56167">DescribeRecordLineList</a></p>
     * @param string $Value <p>记录值，如 TXT：v=spf1 a mx ~all，IP : 200.200.200.200， CNAME : cname.dnspod.com.， MX : mail.dnspod.com.。</p>
     * @param integer $DomainId <p>域名 ID 。参数 DomainId 优先级比参数 Domain 高，如果传递参数 DomainId 将忽略参数 Domain 。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/56172">DescribeDomainList</a></p>
     * @param string $SubDomain <p>主机记录，如 www，如果不传，默认为 @。</p>
     * @param string $RecordLineId <p>线路的 ID，比如：10=1。参数RecordLineId优先级高于RecordLine，如果同时传递二者，优先使用RecordLineId参数。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/56167">DescribeRecordLineList</a></p>
     * @param integer $TTL <p>TTL，范围1-604800（单位：秒），不同套餐域名最小值不同。</p>
     * @param string $Status <p>记录初始状态，取值范围为 ENABLE 和 DISABLE 。默认为 ENABLE ，如果传入 DISABLE，解析不会生效，也不会验证负载均衡的限制。</p>
     * @param string $Remark <p>备注</p>
     * @param integer $GroupId <p>记录分组 Id。</p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1427/83225">DescribeRecordGroupList</a></p>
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
        if (array_key_exists("Domain",$param) and $param["Domain"] !== null) {
            $this->Domain = $param["Domain"];
        }

        if (array_key_exists("RecordLine",$param) and $param["RecordLine"] !== null) {
            $this->RecordLine = $param["RecordLine"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }

        if (array_key_exists("DomainId",$param) and $param["DomainId"] !== null) {
            $this->DomainId = $param["DomainId"];
        }

        if (array_key_exists("SubDomain",$param) and $param["SubDomain"] !== null) {
            $this->SubDomain = $param["SubDomain"];
        }

        if (array_key_exists("RecordLineId",$param) and $param["RecordLineId"] !== null) {
            $this->RecordLineId = $param["RecordLineId"];
        }

        if (array_key_exists("TTL",$param) and $param["TTL"] !== null) {
            $this->TTL = $param["TTL"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("GroupId",$param) and $param["GroupId"] !== null) {
            $this->GroupId = $param["GroupId"];
        }
    }
}
