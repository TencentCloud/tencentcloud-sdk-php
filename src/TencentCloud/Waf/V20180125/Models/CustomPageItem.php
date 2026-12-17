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
 * 自定义页面信息
 *
 * @method string getID() 获取<p>自定义页面ID</p>
 * @method void setID(string $ID) 设置<p>自定义页面ID</p>
 * @method string getName() 获取<p>页面名</p>
 * @method void setName(string $Name) 设置<p>页面名</p>
 * @method string getType() 获取<p>拦截或响应</p>
 * @method void setType(string $Type) 设置<p>拦截或响应</p>
 * @method string getSource() 获取<p>系统默认或自定义</p>
 * @method void setSource(string $Source) 设置<p>系统默认或自定义</p>
 * @method integer getStatus() 获取<p>响应码</p>
 * @method void setStatus(integer $Status) 设置<p>响应码</p>
 * @method string getContentType() 获取<p>HTTP返回的Content-Type，可选的为application/json、application/html、text/html</p>
 * @method void setContentType(string $ContentType) 设置<p>HTTP返回的Content-Type，可选的为application/json、application/html、text/html</p>
 * @method string getHtml() 获取<p>自定义页面的HTML代码，长度不能超过10240个字符</p>
 * @method void setHtml(string $Html) 设置<p>自定义页面的HTML代码，长度不能超过10240个字符</p>
 * @method array getCustomHeaders() 获取<p>自定义头部信息</p>
 * @method void setCustomHeaders(array $CustomHeaders) 设置<p>自定义头部信息</p>
 * @method integer getMode() 获取<p>0待审核，1审核通过，2审核拒绝</p>
 * @method void setMode(integer $Mode) 设置<p>0待审核，1审核通过，2审核拒绝</p>
 * @method string getDescription() 获取<p>页面描述</p>
 * @method void setDescription(string $Description) 设置<p>页面描述</p>
 * @method integer getPageRuleCount() 获取<p>页面的引用次数</p>
 * @method void setPageRuleCount(integer $PageRuleCount) 设置<p>页面的引用次数</p>
 * @method string getCreateTime() 获取<p>插入时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>插入时间</p>
 * @method array getTagInfos() 获取<p>标签信息</p>
 * @method void setTagInfos(array $TagInfos) 设置<p>标签信息</p>
 */
class CustomPageItem extends AbstractModel
{
    /**
     * @var string <p>自定义页面ID</p>
     */
    public $ID;

    /**
     * @var string <p>页面名</p>
     */
    public $Name;

    /**
     * @var string <p>拦截或响应</p>
     */
    public $Type;

    /**
     * @var string <p>系统默认或自定义</p>
     */
    public $Source;

    /**
     * @var integer <p>响应码</p>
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
     * @var integer <p>0待审核，1审核通过，2审核拒绝</p>
     */
    public $Mode;

    /**
     * @var string <p>页面描述</p>
     */
    public $Description;

    /**
     * @var integer <p>页面的引用次数</p>
     */
    public $PageRuleCount;

    /**
     * @var string <p>插入时间</p>
     */
    public $CreateTime;

    /**
     * @var array <p>标签信息</p>
     */
    public $TagInfos;

    /**
     * @param string $ID <p>自定义页面ID</p>
     * @param string $Name <p>页面名</p>
     * @param string $Type <p>拦截或响应</p>
     * @param string $Source <p>系统默认或自定义</p>
     * @param integer $Status <p>响应码</p>
     * @param string $ContentType <p>HTTP返回的Content-Type，可选的为application/json、application/html、text/html</p>
     * @param string $Html <p>自定义页面的HTML代码，长度不能超过10240个字符</p>
     * @param array $CustomHeaders <p>自定义头部信息</p>
     * @param integer $Mode <p>0待审核，1审核通过，2审核拒绝</p>
     * @param string $Description <p>页面描述</p>
     * @param integer $PageRuleCount <p>页面的引用次数</p>
     * @param string $CreateTime <p>插入时间</p>
     * @param array $TagInfos <p>标签信息</p>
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
        if (array_key_exists("ID",$param) and $param["ID"] !== null) {
            $this->ID = $param["ID"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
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

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("PageRuleCount",$param) and $param["PageRuleCount"] !== null) {
            $this->PageRuleCount = $param["PageRuleCount"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("TagInfos",$param) and $param["TagInfos"] !== null) {
            $this->TagInfos = [];
            foreach ($param["TagInfos"] as $key => $value){
                $obj = new TagInfo();
                $obj->deserialize($value);
                array_push($this->TagInfos, $obj);
            }
        }
    }
}
