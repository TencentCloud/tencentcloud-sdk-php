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
namespace TencentCloud\Essbasic\V20210526\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateBatchSignPinsUrl返回参数结构体
 *
 * @method integer getExpireTime() 获取<p>链接到期时间，在此时间前该设置密码链接都有效。</p><p>单位：秒级时间戳。</p>
 * @method void setExpireTime(integer $ExpireTime) 设置<p>链接到期时间，在此时间前该设置密码链接都有效。</p><p>单位：秒级时间戳。</p>
 * @method string getOperateLongUrl() 获取<p>跳转至腾讯电子签小程序批量设置pin码的<strong>长链接</strong>地址，格式类似于https://res.ess.tencent.cn/xxx。<br>打开此链接将会展示H5中间页面，随后唤起腾讯电子签小程序以进行批量设置pin码。</p><p>注意：</p><ol><li>该链接不支持小程序嵌入，仅支持<strong>移动端浏览器</strong>打开。</li><li><font color="red">生成的链路后面不能再增加参数</font>（会出现覆盖链接中已有参数导致错误）。</li></ol><p>链接默认有效时长为7天。</p>
 * @method void setOperateLongUrl(string $OperateLongUrl) 设置<p>跳转至腾讯电子签小程序批量设置pin码的<strong>长链接</strong>地址，格式类似于https://res.ess.tencent.cn/xxx。<br>打开此链接将会展示H5中间页面，随后唤起腾讯电子签小程序以进行批量设置pin码。</p><p>注意：</p><ol><li>该链接不支持小程序嵌入，仅支持<strong>移动端浏览器</strong>打开。</li><li><font color="red">生成的链路后面不能再增加参数</font>（会出现覆盖链接中已有参数导致错误）。</li></ol><p>链接默认有效时长为7天。</p>
 * @method string getOperateShortUrl() 获取<p>跳转至腾讯电子签小程序批量设置pin码的<strong>短链接</strong>地址，格式类似于 https://essurl.cn/xxx  打开此链接将会展示H5中间页面，随后唤起腾讯电子签小程序以进行批量设置pin码。<br>注意：</p><ol><li>该链接不支持小程序嵌入，仅支持<strong>移动端浏览器</strong>打开。</li><li><font color="red">生成的链路后面不能再增加参数</font>（会出现覆盖链接中已有参数导致错误）。</li></ol><p>链接默认有效时长为7天。</p>
 * @method void setOperateShortUrl(string $OperateShortUrl) 设置<p>跳转至腾讯电子签小程序批量设置pin码的<strong>短链接</strong>地址，格式类似于 https://essurl.cn/xxx  打开此链接将会展示H5中间页面，随后唤起腾讯电子签小程序以进行批量设置pin码。<br>注意：</p><ol><li>该链接不支持小程序嵌入，仅支持<strong>移动端浏览器</strong>打开。</li><li><font color="red">生成的链路后面不能再增加参数</font>（会出现覆盖链接中已有参数导致错误）。</li></ol><p>链接默认有效时长为7天。</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class CreateBatchSignPinsUrlResponse extends AbstractModel
{
    /**
     * @var integer <p>链接到期时间，在此时间前该设置密码链接都有效。</p><p>单位：秒级时间戳。</p>
     */
    public $ExpireTime;

    /**
     * @var string <p>跳转至腾讯电子签小程序批量设置pin码的<strong>长链接</strong>地址，格式类似于https://res.ess.tencent.cn/xxx。<br>打开此链接将会展示H5中间页面，随后唤起腾讯电子签小程序以进行批量设置pin码。</p><p>注意：</p><ol><li>该链接不支持小程序嵌入，仅支持<strong>移动端浏览器</strong>打开。</li><li><font color="red">生成的链路后面不能再增加参数</font>（会出现覆盖链接中已有参数导致错误）。</li></ol><p>链接默认有效时长为7天。</p>
     */
    public $OperateLongUrl;

    /**
     * @var string <p>跳转至腾讯电子签小程序批量设置pin码的<strong>短链接</strong>地址，格式类似于 https://essurl.cn/xxx  打开此链接将会展示H5中间页面，随后唤起腾讯电子签小程序以进行批量设置pin码。<br>注意：</p><ol><li>该链接不支持小程序嵌入，仅支持<strong>移动端浏览器</strong>打开。</li><li><font color="red">生成的链路后面不能再增加参数</font>（会出现覆盖链接中已有参数导致错误）。</li></ol><p>链接默认有效时长为7天。</p>
     */
    public $OperateShortUrl;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $ExpireTime <p>链接到期时间，在此时间前该设置密码链接都有效。</p><p>单位：秒级时间戳。</p>
     * @param string $OperateLongUrl <p>跳转至腾讯电子签小程序批量设置pin码的<strong>长链接</strong>地址，格式类似于https://res.ess.tencent.cn/xxx。<br>打开此链接将会展示H5中间页面，随后唤起腾讯电子签小程序以进行批量设置pin码。</p><p>注意：</p><ol><li>该链接不支持小程序嵌入，仅支持<strong>移动端浏览器</strong>打开。</li><li><font color="red">生成的链路后面不能再增加参数</font>（会出现覆盖链接中已有参数导致错误）。</li></ol><p>链接默认有效时长为7天。</p>
     * @param string $OperateShortUrl <p>跳转至腾讯电子签小程序批量设置pin码的<strong>短链接</strong>地址，格式类似于 https://essurl.cn/xxx  打开此链接将会展示H5中间页面，随后唤起腾讯电子签小程序以进行批量设置pin码。<br>注意：</p><ol><li>该链接不支持小程序嵌入，仅支持<strong>移动端浏览器</strong>打开。</li><li><font color="red">生成的链路后面不能再增加参数</font>（会出现覆盖链接中已有参数导致错误）。</li></ol><p>链接默认有效时长为7天。</p>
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
        if (array_key_exists("ExpireTime",$param) and $param["ExpireTime"] !== null) {
            $this->ExpireTime = $param["ExpireTime"];
        }

        if (array_key_exists("OperateLongUrl",$param) and $param["OperateLongUrl"] !== null) {
            $this->OperateLongUrl = $param["OperateLongUrl"];
        }

        if (array_key_exists("OperateShortUrl",$param) and $param["OperateShortUrl"] !== null) {
            $this->OperateShortUrl = $param["OperateShortUrl"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
