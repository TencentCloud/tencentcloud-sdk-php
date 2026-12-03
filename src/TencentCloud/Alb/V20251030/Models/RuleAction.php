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
namespace TencentCloud\Alb\V20251030\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 转发规则动作
 *
 * @method integer getOrder() 获取<p>转发动作执行顺序，不能重复，按从小到大顺序执行。取值范围：1 ~ 50000。</p>
 * @method void setOrder(integer $Order) 设置<p>转发动作执行顺序，不能重复，按从小到大顺序执行。取值范围：1 ~ 50000。</p>
 * @method string getType() 获取<p>转发动作类型。转发动作必选包含TargetGroup,Redirect,FixedResponse其中一个，并且执行顺序放在最后。</p><p>枚举值：</p><ul><li>TargetGroup： 转发至目标组</li><li>Redirect： 重定向</li><li>FixedResponse： 返回固定内容</li><li>Rewrite： 重写</li><li>InsertHeader： 写入HTTP Header</li><li>RemoveHeader： 删除HTTP Header</li><li>Cors： 跨域</li></ul>
 * @method void setType(string $Type) 设置<p>转发动作类型。转发动作必选包含TargetGroup,Redirect,FixedResponse其中一个，并且执行顺序放在最后。</p><p>枚举值：</p><ul><li>TargetGroup： 转发至目标组</li><li>Redirect： 重定向</li><li>FixedResponse： 返回固定内容</li><li>Rewrite： 重写</li><li>InsertHeader： 写入HTTP Header</li><li>RemoveHeader： 删除HTTP Header</li><li>Cors： 跨域</li></ul>
 * @method FixedResponseInfo getFixedResponseConfig() 获取<p>固定响应内容配置。</p>
 * @method void setFixedResponseConfig(FixedResponseInfo $FixedResponseConfig) 设置<p>固定响应内容配置。</p>
 * @method InsertHTTPHeaderInfo getInsertHeaderConfig() 获取<p>插入HTTP Header配置。</p>
 * @method void setInsertHeaderConfig(InsertHTTPHeaderInfo $InsertHeaderConfig) 设置<p>插入HTTP Header配置。</p>
 * @method HTTPRedirectInfo getRedirectConfig() 获取<p>重定向配置。除HttpCode外，其他配置不能都使用默认值。</p>
 * @method void setRedirectConfig(HTTPRedirectInfo $RedirectConfig) 设置<p>重定向配置。除HttpCode外，其他配置不能都使用默认值。</p>
 * @method RemoveHTTPHeaderInfo getRemoveHeaderConfig() 获取<p>删除HTTP Header配置。</p>
 * @method void setRemoveHeaderConfig(RemoveHTTPHeaderInfo $RemoveHeaderConfig) 设置<p>删除HTTP Header配置。</p>
 * @method HTTPRewriteInfo getRewriteConfig() 获取<p>重写配置。</p>
 * @method void setRewriteConfig(HTTPRewriteInfo $RewriteConfig) 设置<p>重写配置。</p>
 * @method TargetGroupConfig getTargetGroupConfig() 获取<p>转发目标组配置。</p>
 * @method void setTargetGroupConfig(TargetGroupConfig $TargetGroupConfig) 设置<p>转发目标组配置。</p>
 * @method CorsConfig getCorsConfig() 获取<p>CORS跨域配置</p>
 * @method void setCorsConfig(CorsConfig $CorsConfig) 设置<p>CORS跨域配置</p>
 */
class RuleAction extends AbstractModel
{
    /**
     * @var integer <p>转发动作执行顺序，不能重复，按从小到大顺序执行。取值范围：1 ~ 50000。</p>
     */
    public $Order;

    /**
     * @var string <p>转发动作类型。转发动作必选包含TargetGroup,Redirect,FixedResponse其中一个，并且执行顺序放在最后。</p><p>枚举值：</p><ul><li>TargetGroup： 转发至目标组</li><li>Redirect： 重定向</li><li>FixedResponse： 返回固定内容</li><li>Rewrite： 重写</li><li>InsertHeader： 写入HTTP Header</li><li>RemoveHeader： 删除HTTP Header</li><li>Cors： 跨域</li></ul>
     */
    public $Type;

    /**
     * @var FixedResponseInfo <p>固定响应内容配置。</p>
     */
    public $FixedResponseConfig;

    /**
     * @var InsertHTTPHeaderInfo <p>插入HTTP Header配置。</p>
     */
    public $InsertHeaderConfig;

    /**
     * @var HTTPRedirectInfo <p>重定向配置。除HttpCode外，其他配置不能都使用默认值。</p>
     */
    public $RedirectConfig;

    /**
     * @var RemoveHTTPHeaderInfo <p>删除HTTP Header配置。</p>
     */
    public $RemoveHeaderConfig;

    /**
     * @var HTTPRewriteInfo <p>重写配置。</p>
     */
    public $RewriteConfig;

    /**
     * @var TargetGroupConfig <p>转发目标组配置。</p>
     */
    public $TargetGroupConfig;

    /**
     * @var CorsConfig <p>CORS跨域配置</p>
     */
    public $CorsConfig;

    /**
     * @param integer $Order <p>转发动作执行顺序，不能重复，按从小到大顺序执行。取值范围：1 ~ 50000。</p>
     * @param string $Type <p>转发动作类型。转发动作必选包含TargetGroup,Redirect,FixedResponse其中一个，并且执行顺序放在最后。</p><p>枚举值：</p><ul><li>TargetGroup： 转发至目标组</li><li>Redirect： 重定向</li><li>FixedResponse： 返回固定内容</li><li>Rewrite： 重写</li><li>InsertHeader： 写入HTTP Header</li><li>RemoveHeader： 删除HTTP Header</li><li>Cors： 跨域</li></ul>
     * @param FixedResponseInfo $FixedResponseConfig <p>固定响应内容配置。</p>
     * @param InsertHTTPHeaderInfo $InsertHeaderConfig <p>插入HTTP Header配置。</p>
     * @param HTTPRedirectInfo $RedirectConfig <p>重定向配置。除HttpCode外，其他配置不能都使用默认值。</p>
     * @param RemoveHTTPHeaderInfo $RemoveHeaderConfig <p>删除HTTP Header配置。</p>
     * @param HTTPRewriteInfo $RewriteConfig <p>重写配置。</p>
     * @param TargetGroupConfig $TargetGroupConfig <p>转发目标组配置。</p>
     * @param CorsConfig $CorsConfig <p>CORS跨域配置</p>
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
        if (array_key_exists("Order",$param) and $param["Order"] !== null) {
            $this->Order = $param["Order"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("FixedResponseConfig",$param) and $param["FixedResponseConfig"] !== null) {
            $this->FixedResponseConfig = new FixedResponseInfo();
            $this->FixedResponseConfig->deserialize($param["FixedResponseConfig"]);
        }

        if (array_key_exists("InsertHeaderConfig",$param) and $param["InsertHeaderConfig"] !== null) {
            $this->InsertHeaderConfig = new InsertHTTPHeaderInfo();
            $this->InsertHeaderConfig->deserialize($param["InsertHeaderConfig"]);
        }

        if (array_key_exists("RedirectConfig",$param) and $param["RedirectConfig"] !== null) {
            $this->RedirectConfig = new HTTPRedirectInfo();
            $this->RedirectConfig->deserialize($param["RedirectConfig"]);
        }

        if (array_key_exists("RemoveHeaderConfig",$param) and $param["RemoveHeaderConfig"] !== null) {
            $this->RemoveHeaderConfig = new RemoveHTTPHeaderInfo();
            $this->RemoveHeaderConfig->deserialize($param["RemoveHeaderConfig"]);
        }

        if (array_key_exists("RewriteConfig",$param) and $param["RewriteConfig"] !== null) {
            $this->RewriteConfig = new HTTPRewriteInfo();
            $this->RewriteConfig->deserialize($param["RewriteConfig"]);
        }

        if (array_key_exists("TargetGroupConfig",$param) and $param["TargetGroupConfig"] !== null) {
            $this->TargetGroupConfig = new TargetGroupConfig();
            $this->TargetGroupConfig->deserialize($param["TargetGroupConfig"]);
        }

        if (array_key_exists("CorsConfig",$param) and $param["CorsConfig"] !== null) {
            $this->CorsConfig = new CorsConfig();
            $this->CorsConfig->deserialize($param["CorsConfig"]);
        }
    }
}
