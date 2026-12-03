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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 评测在线服务API调用信息
 *
 * @method string getServiceGroupId() 获取服务组ID
 * @method void setServiceGroupId(string $ServiceGroupId) 设置服务组ID
 * @method string getServiceGroupName() 获取服务组名称
 * @method void setServiceGroupName(string $ServiceGroupName) 设置服务组名称
 * @method string getServiceId() 获取服务ID
 * @method void setServiceId(string $ServiceId) 设置服务ID
 * @method string getServiceVersion() 获取服务版本
 * @method void setServiceVersion(string $ServiceVersion) 设置服务版本
 * @method string getURLPrefix() 获取URL前缀
 * @method void setURLPrefix(string $URLPrefix) 设置URL前缀
 * @method string getPathSuffix() 获取路径后缀
 * @method void setPathSuffix(string $PathSuffix) 设置路径后缀
 * @method string getAuthToken() 获取鉴权Token
 * @method void setAuthToken(string $AuthToken) 设置鉴权Token
 */
class ModelServiceAPIInfo extends AbstractModel
{
    /**
     * @var string 服务组ID
     */
    public $ServiceGroupId;

    /**
     * @var string 服务组名称
     */
    public $ServiceGroupName;

    /**
     * @var string 服务ID
     */
    public $ServiceId;

    /**
     * @var string 服务版本
     */
    public $ServiceVersion;

    /**
     * @var string URL前缀
     */
    public $URLPrefix;

    /**
     * @var string 路径后缀
     */
    public $PathSuffix;

    /**
     * @var string 鉴权Token
     */
    public $AuthToken;

    /**
     * @param string $ServiceGroupId 服务组ID
     * @param string $ServiceGroupName 服务组名称
     * @param string $ServiceId 服务ID
     * @param string $ServiceVersion 服务版本
     * @param string $URLPrefix URL前缀
     * @param string $PathSuffix 路径后缀
     * @param string $AuthToken 鉴权Token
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
        if (array_key_exists("ServiceGroupId",$param) and $param["ServiceGroupId"] !== null) {
            $this->ServiceGroupId = $param["ServiceGroupId"];
        }

        if (array_key_exists("ServiceGroupName",$param) and $param["ServiceGroupName"] !== null) {
            $this->ServiceGroupName = $param["ServiceGroupName"];
        }

        if (array_key_exists("ServiceId",$param) and $param["ServiceId"] !== null) {
            $this->ServiceId = $param["ServiceId"];
        }

        if (array_key_exists("ServiceVersion",$param) and $param["ServiceVersion"] !== null) {
            $this->ServiceVersion = $param["ServiceVersion"];
        }

        if (array_key_exists("URLPrefix",$param) and $param["URLPrefix"] !== null) {
            $this->URLPrefix = $param["URLPrefix"];
        }

        if (array_key_exists("PathSuffix",$param) and $param["PathSuffix"] !== null) {
            $this->PathSuffix = $param["PathSuffix"];
        }

        if (array_key_exists("AuthToken",$param) and $param["AuthToken"] !== null) {
            $this->AuthToken = $param["AuthToken"];
        }
    }
}
