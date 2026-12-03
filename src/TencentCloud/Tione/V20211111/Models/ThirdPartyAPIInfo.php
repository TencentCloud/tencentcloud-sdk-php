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
 * 评测第三方模型API信息
 *
 * @method string getURL() 获取第三方URL
 * @method void setURL(string $URL) 设置第三方URL
 * @method AuthorizationHTTPHeader getAuthorizationHTTPHeader() 获取评测第三方服务鉴权HTTP Header信息
 * @method void setAuthorizationHTTPHeader(AuthorizationHTTPHeader $AuthorizationHTTPHeader) 设置评测第三方服务鉴权HTTP Header信息
 * @method string getPathSuffix() 获取调用对话补全的 Path
 * @method void setPathSuffix(string $PathSuffix) 设置调用对话补全的 Path
 */
class ThirdPartyAPIInfo extends AbstractModel
{
    /**
     * @var string 第三方URL
     */
    public $URL;

    /**
     * @var AuthorizationHTTPHeader 评测第三方服务鉴权HTTP Header信息
     */
    public $AuthorizationHTTPHeader;

    /**
     * @var string 调用对话补全的 Path
     */
    public $PathSuffix;

    /**
     * @param string $URL 第三方URL
     * @param AuthorizationHTTPHeader $AuthorizationHTTPHeader 评测第三方服务鉴权HTTP Header信息
     * @param string $PathSuffix 调用对话补全的 Path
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
        if (array_key_exists("URL",$param) and $param["URL"] !== null) {
            $this->URL = $param["URL"];
        }

        if (array_key_exists("AuthorizationHTTPHeader",$param) and $param["AuthorizationHTTPHeader"] !== null) {
            $this->AuthorizationHTTPHeader = new AuthorizationHTTPHeader();
            $this->AuthorizationHTTPHeader->deserialize($param["AuthorizationHTTPHeader"]);
        }

        if (array_key_exists("PathSuffix",$param) and $param["PathSuffix"] !== null) {
            $this->PathSuffix = $param["PathSuffix"];
        }
    }
}
