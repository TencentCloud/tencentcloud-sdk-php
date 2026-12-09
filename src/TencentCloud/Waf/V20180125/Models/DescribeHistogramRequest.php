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
namespace TencentCloud\Waf\V20180125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeHistogram请求参数结构体
 *
 * @method string getFromTime() 获取<p>起始时间</p>
 * @method void setFromTime(string $FromTime) 设置<p>起始时间</p>
 * @method string getToTime() 获取<p>结束时间</p>
 * @method void setToTime(string $ToTime) 设置<p>结束时间</p>
 * @method string getQueryField() 获取<p>聚类字段，ip为ip聚合，art为响应耗时聚合，url为url聚合，local为ip转化的城市聚合,qps为每秒请求数峰值的聚合，up为上行带宽峰值聚合，down为下行带峰值聚合</p>
 * @method void setQueryField(string $QueryField) 设置<p>聚类字段，ip为ip聚合，art为响应耗时聚合，url为url聚合，local为ip转化的城市聚合,qps为每秒请求数峰值的聚合，up为上行带宽峰值聚合，down为下行带峰值聚合</p>
 * @method string getSource() 获取<p>条件，access为访问日志，attack为攻击日志</p>
 * @method void setSource(string $Source) 设置<p>条件，access为访问日志，attack为攻击日志</p>
 * @method string getHost() 获取<p>兼容Host，逐步淘汰Host字段</p>
 * @method void setHost(string $Host) 设置<p>兼容Host，逐步淘汰Host字段</p>
 * @method string getEdition() 获取<p>只有两个值有效，sparta-waf，clb-waf，不传则不过滤</p>
 * @method void setEdition(string $Edition) 设置<p>只有两个值有效，sparta-waf，clb-waf，不传则不过滤</p>
 * @method string getInstanceID() 获取<p>WAF实例ID，不传则不过滤</p>
 * @method void setInstanceID(string $InstanceID) 设置<p>WAF实例ID，不传则不过滤</p>
 * @method string getDomain() 获取<p>域名过滤，不传则不过滤，用于替代Host字段，逐步淘汰Host</p>
 * @method void setDomain(string $Domain) 设置<p>域名过滤，不传则不过滤，用于替代Host字段，逐步淘汰Host</p>
 */
class DescribeHistogramRequest extends AbstractModel
{
    /**
     * @var string <p>起始时间</p>
     */
    public $FromTime;

    /**
     * @var string <p>结束时间</p>
     */
    public $ToTime;

    /**
     * @var string <p>聚类字段，ip为ip聚合，art为响应耗时聚合，url为url聚合，local为ip转化的城市聚合,qps为每秒请求数峰值的聚合，up为上行带宽峰值聚合，down为下行带峰值聚合</p>
     */
    public $QueryField;

    /**
     * @var string <p>条件，access为访问日志，attack为攻击日志</p>
     */
    public $Source;

    /**
     * @var string <p>兼容Host，逐步淘汰Host字段</p>
     */
    public $Host;

    /**
     * @var string <p>只有两个值有效，sparta-waf，clb-waf，不传则不过滤</p>
     */
    public $Edition;

    /**
     * @var string <p>WAF实例ID，不传则不过滤</p>
     */
    public $InstanceID;

    /**
     * @var string <p>域名过滤，不传则不过滤，用于替代Host字段，逐步淘汰Host</p>
     */
    public $Domain;

    /**
     * @param string $FromTime <p>起始时间</p>
     * @param string $ToTime <p>结束时间</p>
     * @param string $QueryField <p>聚类字段，ip为ip聚合，art为响应耗时聚合，url为url聚合，local为ip转化的城市聚合,qps为每秒请求数峰值的聚合，up为上行带宽峰值聚合，down为下行带峰值聚合</p>
     * @param string $Source <p>条件，access为访问日志，attack为攻击日志</p>
     * @param string $Host <p>兼容Host，逐步淘汰Host字段</p>
     * @param string $Edition <p>只有两个值有效，sparta-waf，clb-waf，不传则不过滤</p>
     * @param string $InstanceID <p>WAF实例ID，不传则不过滤</p>
     * @param string $Domain <p>域名过滤，不传则不过滤，用于替代Host字段，逐步淘汰Host</p>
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
        if (array_key_exists("FromTime",$param) and $param["FromTime"] !== null) {
            $this->FromTime = $param["FromTime"];
        }

        if (array_key_exists("ToTime",$param) and $param["ToTime"] !== null) {
            $this->ToTime = $param["ToTime"];
        }

        if (array_key_exists("QueryField",$param) and $param["QueryField"] !== null) {
            $this->QueryField = $param["QueryField"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }

        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("Edition",$param) and $param["Edition"] !== null) {
            $this->Edition = $param["Edition"];
        }

        if (array_key_exists("InstanceID",$param) and $param["InstanceID"] !== null) {
            $this->InstanceID = $param["InstanceID"];
        }

        if (array_key_exists("Domain",$param) and $param["Domain"] !== null) {
            $this->Domain = $param["Domain"];
        }
    }
}
