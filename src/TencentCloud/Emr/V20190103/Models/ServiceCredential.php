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
namespace TencentCloud\Emr\V20190103\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 组件在kdc相关配置信息
 *
 * @method string getService() 获取<p>服务</p>
 * @method void setService(string $Service) 设置<p>服务</p>
 * @method string getPrincipal() 获取<p>principal名称</p>
 * @method void setPrincipal(string $Principal) 设置<p>principal名称</p>
 * @method string getKeyTabUrl() 获取<p>keytab的下载地址</p>
 * @method void setKeyTabUrl(string $KeyTabUrl) 设置<p>keytab的下载地址</p>
 * @method string getKeyTabMd5() 获取<p>下载文件的md5</p>
 * @method void setKeyTabMd5(string $KeyTabMd5) 设置<p>下载文件的md5</p>
 * @method string getHttpPrincipal() 获取<p>服务的principal</p>
 * @method void setHttpPrincipal(string $HttpPrincipal) 设置<p>服务的principal</p>
 */
class ServiceCredential extends AbstractModel
{
    /**
     * @var string <p>服务</p>
     */
    public $Service;

    /**
     * @var string <p>principal名称</p>
     */
    public $Principal;

    /**
     * @var string <p>keytab的下载地址</p>
     */
    public $KeyTabUrl;

    /**
     * @var string <p>下载文件的md5</p>
     */
    public $KeyTabMd5;

    /**
     * @var string <p>服务的principal</p>
     */
    public $HttpPrincipal;

    /**
     * @param string $Service <p>服务</p>
     * @param string $Principal <p>principal名称</p>
     * @param string $KeyTabUrl <p>keytab的下载地址</p>
     * @param string $KeyTabMd5 <p>下载文件的md5</p>
     * @param string $HttpPrincipal <p>服务的principal</p>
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
        if (array_key_exists("Service",$param) and $param["Service"] !== null) {
            $this->Service = $param["Service"];
        }

        if (array_key_exists("Principal",$param) and $param["Principal"] !== null) {
            $this->Principal = $param["Principal"];
        }

        if (array_key_exists("KeyTabUrl",$param) and $param["KeyTabUrl"] !== null) {
            $this->KeyTabUrl = $param["KeyTabUrl"];
        }

        if (array_key_exists("KeyTabMd5",$param) and $param["KeyTabMd5"] !== null) {
            $this->KeyTabMd5 = $param["KeyTabMd5"];
        }

        if (array_key_exists("HttpPrincipal",$param) and $param["HttpPrincipal"] !== null) {
            $this->HttpPrincipal = $param["HttpPrincipal"];
        }
    }
}
