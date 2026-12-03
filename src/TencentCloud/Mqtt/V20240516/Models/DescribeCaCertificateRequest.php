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
namespace TencentCloud\Mqtt\V20240516\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeCaCertificate请求参数结构体
 *
 * @method string getCaSn() 获取<p>CA证书的ID号，可以从 <a href="https://cloud.tencent.com/document/api/1778/116206">DescribeCaCertificates</a>接口、控制台、证书文件中获得。</p>
 * @method void setCaSn(string $CaSn) 设置<p>CA证书的ID号，可以从 <a href="https://cloud.tencent.com/document/api/1778/116206">DescribeCaCertificates</a>接口、控制台、证书文件中获得。</p>
 * @method string getInstanceId() 获取<p>腾讯云MQTT实例ID，从 <a href="https://cloud.tencent.com/document/api/1778/111029">DescribeInstanceList</a>接口或控制台获得。</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>腾讯云MQTT实例ID，从 <a href="https://cloud.tencent.com/document/api/1778/111029">DescribeInstanceList</a>接口或控制台获得。</p>
 */
class DescribeCaCertificateRequest extends AbstractModel
{
    /**
     * @var string <p>CA证书的ID号，可以从 <a href="https://cloud.tencent.com/document/api/1778/116206">DescribeCaCertificates</a>接口、控制台、证书文件中获得。</p>
     */
    public $CaSn;

    /**
     * @var string <p>腾讯云MQTT实例ID，从 <a href="https://cloud.tencent.com/document/api/1778/111029">DescribeInstanceList</a>接口或控制台获得。</p>
     */
    public $InstanceId;

    /**
     * @param string $CaSn <p>CA证书的ID号，可以从 <a href="https://cloud.tencent.com/document/api/1778/116206">DescribeCaCertificates</a>接口、控制台、证书文件中获得。</p>
     * @param string $InstanceId <p>腾讯云MQTT实例ID，从 <a href="https://cloud.tencent.com/document/api/1778/111029">DescribeInstanceList</a>接口或控制台获得。</p>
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
        if (array_key_exists("CaSn",$param) and $param["CaSn"] !== null) {
            $this->CaSn = $param["CaSn"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }
    }
}
