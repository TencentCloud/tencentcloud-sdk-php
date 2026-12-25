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
namespace TencentCloud\Tcb\V20180608\Models;
use TencentCloud\Common\AbstractModel;

/**
 * session 源配置
 *
 * @method string getSessionSource() 获取<p>session 来源</p><p>枚举值：</p><ul><li>HEADER： 请求头</li><li>COOKIE： 请求cookie</li><li>QUERY_STRING： 请求query</li></ul>
 * @method void setSessionSource(string $SessionSource) 设置<p>session 来源</p><p>枚举值：</p><ul><li>HEADER： 请求头</li><li>COOKIE： 请求cookie</li><li>QUERY_STRING： 请求query</li></ul>
 * @method string getSessionName() 获取<p>session 名称，以字母开头，非首字母可包含数字、字母、下划线、中划线，长度5-40个字符</p>
 * @method void setSessionName(string $SessionName) 设置<p>session 名称，以字母开头，非首字母可包含数字、字母、下划线、中划线，长度5-40个字符</p>
 * @method string getSessionPath() 获取<p>session 对应的路径信息</p>
 * @method void setSessionPath(string $SessionPath) 设置<p>session 对应的路径信息</p>
 */
class SessionSourceInfo extends AbstractModel
{
    /**
     * @var string <p>session 来源</p><p>枚举值：</p><ul><li>HEADER： 请求头</li><li>COOKIE： 请求cookie</li><li>QUERY_STRING： 请求query</li></ul>
     */
    public $SessionSource;

    /**
     * @var string <p>session 名称，以字母开头，非首字母可包含数字、字母、下划线、中划线，长度5-40个字符</p>
     */
    public $SessionName;

    /**
     * @var string <p>session 对应的路径信息</p>
     */
    public $SessionPath;

    /**
     * @param string $SessionSource <p>session 来源</p><p>枚举值：</p><ul><li>HEADER： 请求头</li><li>COOKIE： 请求cookie</li><li>QUERY_STRING： 请求query</li></ul>
     * @param string $SessionName <p>session 名称，以字母开头，非首字母可包含数字、字母、下划线、中划线，长度5-40个字符</p>
     * @param string $SessionPath <p>session 对应的路径信息</p>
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
        if (array_key_exists("SessionSource",$param) and $param["SessionSource"] !== null) {
            $this->SessionSource = $param["SessionSource"];
        }

        if (array_key_exists("SessionName",$param) and $param["SessionName"] !== null) {
            $this->SessionName = $param["SessionName"];
        }

        if (array_key_exists("SessionPath",$param) and $param["SessionPath"] !== null) {
            $this->SessionPath = $param["SessionPath"];
        }
    }
}
