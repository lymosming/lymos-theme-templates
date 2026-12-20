***** 禁止AI修改此文件 *****
# 需求
wordpress主题lymos-theme开发，在原有基础上开发实现多项pro版付费功能。

# pro版付费功能如下
1. Typography options
2. sticky header
3. Icon Options
4. color options
5. Related Products
6. Back to Top Button
7. Site Layouts Option

# 要求
1. license的获取，请使用lymos-theme/license目录下的类
2. 没有付费以上pro版功能都不可使用
3. 需要兼容PC端与移动端
4. 以上7个功能都需要完整实现，包括后台配置和前台显示使用等

# 环境
1. 项目目录：E:\www\wpplugin\wp-content\themes\lymos-theme
2. php路径：E:\server\php\php-8.2.8\php.exe

============================================================================
# 需求
wordpress主题lymos-theme开发，完整开发产品前台详情页上半部分。

# 说明
1. 框架插件是woocommerce
2. 其中的一个文件：wp-content\themes\lymos-theme\templates\woocommerce\gallery.php，你可以从这个文件找出其他相关文件读懂原有逻辑。但是你可以不用保留原有逻辑，按要求进行开发即可。

# 要求
1. 左侧产品图展示。缩略图，放大，多个缩略图切换等，参考一般比较流行的电商网站实现
2. 右侧产品短描述，价格，属性选择，数量加购，加车等
3. 兼容woocommerce的产品类型：Simple product，Grouped product，External/Affiliate product，Variable product
4. 属性选择不要用下拉框，改用tab方式
5. 兼容PC端和移动端
6. 尽量美观
7. 发挥你的想象与构思，做到美观好用
8. 其他你想到的都可以加上

# 修改1
做以下修改：1. 分隔式不够明显，请修改； 2. 缩略图高度减少一些，图片多的话会拉很长； 3. 产品title弄到右边板块去

# 修改2
wordpress主题lymos-theme开发，产品前台详情页帮我把产品Title显示到右边区域

# 修改3
wordpress主题lymos-theme开发，wpi-gallery-next与wpi-gallery-prev改成鼠标悬浮后，不要上下移动。

# 修改4
wordpress主题lymos-theme开发，请开发兼容Elementor页面，添加woocommerce product list widget的场景。现在遇到的问题是：页面添加elementor product list widget后前端显示很乱。

# 修改5
主题模板导入功能：产品导入没有成功，图片也没有导入成功。源数据文件是：wp-content\themes\lymos-theme\template-data\rss\ecommerce-site\ecommerce-site.xml 请看看是什么问题并修复它

# 修改6
1. "Import Demo — Confirmation"之前加一步plugins： Woocommerce / Elementor插件依赖的判断，是否已经安装，如果没有安装，允许用户勾选，勾选后，主题帮他安装插件依赖。
2. 点击"Confirm Import"时加一个loading动画
3. 加上import进度条显示
4. import成功后的提示把alert改成跟"Import Demo — Confirmation"一样的美观弹窗提示

# 修改7
1. Import Demo后顶部菜单没有生效还是旧的，请修复
2. Import Demo后底部也没有生效还是旧的，请修复

# update 8
1. 多次Import 相同的Demo模板后，数据会叠加，导致菜单/底部数据等一堆重复。请修复
