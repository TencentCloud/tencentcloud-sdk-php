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
 * AddBlockPage请求参数结构体
 *
 * @method string getName() 获取<p>展示的名称，长度不能超过30个字符</p>
 * @method void setName(string $Name) 设置<p>展示的名称，长度不能超过30个字符</p>
 * @method integer getStatus() 获取<p>HTTP状态码，可选的为2XX、4XX、624（CLB-WAF类型的域名只允许应用状态码为624的自定义拦截页面）</p>
 * @method void setStatus(integer $Status) 设置<p>HTTP状态码，可选的为2XX、4XX、624（CLB-WAF类型的域名只允许应用状态码为624的自定义拦截页面）</p>
 * @method string getContentType() 获取<p>HTTP返回的Content-Type，可选的为application/json、application/html、text/html</p>
 * @method void setContentType(string $ContentType) 设置<p>HTTP返回的Content-Type，可选的为application/json、application/html、text/html</p>
 * @method string getHtml() 获取<p>自定义页面的HTML代码，长度不能超过10240个字符</p>
 * @method void setHtml(string $Html) 设置<p>自定义页面的HTML代码，长度不能超过10240个字符</p>
 * @method array getCustomHeaders() 获取<p>自定义头部信息</p>
 * @method void setCustomHeaders(array $CustomHeaders) 设置<p>自定义头部信息</p>
 * @method string getId() 获取<p>记录ID，新增传空；编辑则传对应ID接口</p>
 * @method void setId(string $Id) 设置<p>记录ID，新增传空；编辑则传对应ID接口</p>
 * @method string getDesc() 获取<p>页面描述</p>
 * @method void setDesc(string $Desc) 设置<p>页面描述</p>
 * @method array getTags() 获取<p>标签信息</p>
 * @method void setTags(array $Tags) 设置<p>标签信息</p>
 */
class AddBlockPageRequest extends AbstractModel
{
    /**
     * @var string <p>展示的名称，长度不能超过30个字符</p>
     */
    public $Name;

    /**
     * @var integer <p>HTTP状态码，可选的为2XX、4XX、624（CLB-WAF类型的域名只允许应用状态码为624的自定义拦截页面）</p>
     */
    public $Status;

    /**
     * @var string <p>HTTP返回的Content-Type，可选的为application/json、application/html、text/html</p>
     */
    public $ContentType;

    /**
     * @var string <p>自定义页面的HTML代码，长度不能超过10240个字符</p>
     */
    public $Html;

    /**
     * @var array <p>自定义头部信息</p>
     */
    public $CustomHeaders;

    /**
     * @var string <p>记录ID，新增传空；编辑则传对应ID接口</p>
     */
    public $Id;

    /**
     * @var string <p>页面描述</p>
     */
    public $Desc;

    /**
     * @var array <p>标签信息</p>
     */
    public $Tags;

    /**
     * @param string $Name <p>展示的名称，长度不能超过30个字符</p>
     * @param integer $Status <p>HTTP状态码，可选的为2XX、4XX、624（CLB-WAF类型的域名只允许应用状态码为624的自定义拦截页面）</p>
     * @param string $ContentType <p>HTTP返回的Content-Type，可选的为application/json、application/html、text/html</p>
     * @param string $Html <p>自定义页面的HTML代码，长度不能超过10240个字符</p>
     * @param array $CustomHeaders <p>自定义头部信息</p>
     * @param string $Id <p>记录ID，新增传空；编辑则传对应ID接口</p>
     * @param string $Desc <p>页面描述</p>
     * @param array $Tags <p>标签信息</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("ContentType",$param) and $param["ContentType"] !== null) {
            $this->ContentType = $param["ContentType"];
        }

        if (array_key_exists("Html",$param) and $param["Html"] !== null) {
            $this->Html = $param["Html"];
        }

        if (array_key_exists("CustomHeaders",$param) and $param["CustomHeaders"] !== null) {
            $this->CustomHeaders = [];
            foreach ($param["CustomHeaders"] as $key => $value){
                $obj = new CustomHeader();
                $obj->deserialize($value);
                array_push($this->CustomHeaders, $obj);
            }
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Desc",$param) and $param["Desc"] !== null) {
            $this->Desc = $param["Desc"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new TagInfo();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }
    }
}
